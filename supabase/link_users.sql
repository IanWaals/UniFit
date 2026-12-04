-- supabase/link_users.sql
-- Links rows in public.students to their login in auth.users.
-- Run the steps in order in the Supabase SQL editor (after roles.sql).
--
-- Naming scheme: a student logs in as u{student_nr}@unifit.org
--   e.g. student_nr 1523368741  ->  u1523368741@unifit.org
--
-- It does not matter what is created first: the student row or the login.
-- Whichever comes second makes the link (steps 2 and 3).

-- ---------------------------------------------------------------
-- STEP 1: link column
-- ---------------------------------------------------------------
-- on delete set null: deleting a login keeps the student and their data.
alter table public.students
  add column if not exists auth_user_id uuid unique
  references auth.users(id) on delete set null;

-- ---------------------------------------------------------------
-- STEP 2: new login created -> link it to the existing student row
-- ---------------------------------------------------------------
create or replace function public.link_student_on_signup()
returns trigger
language plpgsql
security definer
set search_path = ''
as $$
declare
  nr text;
begin
  -- u1523368741@unifit.org -> '1523368741' (null for any other email).
  -- Compared as text, so this can never throw: an error here would block the login from being created.
  nr := substring(lower(new.email) from '^u([0-9]+)@unifit\.org$');
  if nr is not null then
    update public.students
    set auth_user_id = new.id
    where student_nr::text = nr and auth_user_id is null;
  end if;
  return new;
end;
$$;

drop trigger if exists link_student_on_signup on auth.users;
create trigger link_student_on_signup
after insert on auth.users          -- AFTER: the auth row must exist for the foreign key
for each row execute function public.link_student_on_signup();

-- ---------------------------------------------------------------
-- STEP 3: new student row added -> link it to an existing login
-- ---------------------------------------------------------------
create or replace function public.link_login_on_student_insert()
returns trigger
language plpgsql
security definer
set search_path = ''
as $$
begin
  if new.auth_user_id is null then
    select id into new.auth_user_id
    from auth.users
    where lower(email) = 'u' || new.student_nr || '@unifit.org';
  end if;
  return new;
end;
$$;

drop trigger if exists link_login_on_student_insert on public.students;
create trigger link_login_on_student_insert
before insert on public.students
for each row execute function public.link_login_on_student_insert();

-- ---------------------------------------------------------------
-- STEP 4: link everything that already exists (run once, safe to repeat)
-- ---------------------------------------------------------------
update public.students s
set auth_user_id = u.id
from auth.users u
where s.auth_user_id is null
  and lower(u.email) = 'u' || s.student_nr || '@unifit.org';

-- ---------------------------------------------------------------
-- STEP 5: check
-- Students without a login show email = null.
-- ---------------------------------------------------------------
select s.student_nr, s.full_name, u.email, u.raw_app_meta_data ->> 'role' as role
from public.students s
left join auth.users u on u.id = s.auth_user_id
order by s.student_nr;

-- ---------------------------------------------------------------
-- STEP 6: Row Level Security
-- Students only see their own row; teachers see all.
-- ---------------------------------------------------------------
alter table public.students enable row level security;

drop policy if exists "students read own row" on public.students;
create policy "students read own row" on public.students
for select to authenticated
using (auth_user_id = (select auth.uid()));

drop policy if exists "teachers read all students" on public.students;
create policy "teachers read all students" on public.students
for select to authenticated
using (((select auth.jwt()) -> 'app_metadata' ->> 'role') = 'teacher');

-- Example for a table keyed on student_nr (repeat for grades, student_levels, ...):
-- alter table public.grades enable row level security;
-- create policy "students read own grades" on public.grades
-- for select to authenticated
-- using (student_nr = (select student_nr from public.students
--                      where auth_user_id = (select auth.uid())));

-- ---------------------------------------------------------------
-- STEP 7 (later): drop the old password column
-- Passwords live in auth.users now. Only run this once nothing reads it any more.
-- ---------------------------------------------------------------
-- alter table public.students drop column password_hash;
