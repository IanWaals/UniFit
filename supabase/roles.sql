-- supabase/roles.sql
-- Teacher / student roles for Unifit.
-- Run the steps in order in the Supabase SQL editor.
--
-- The role is stored in auth.users.raw_app_meta_data -> 'role' (= app_metadata.role).
-- Users cannot change app_metadata themselves, so it is safe to base access on.
-- Never use user_metadata for roles: users can edit that with their own token.
--
-- Naming scheme: {number}@teacher.unifit.org -> teacher, everything else -> student.

-- ---------------------------------------------------------------
-- STEP 1: set the role automatically when an account is created
-- ---------------------------------------------------------------
create or replace function public.set_role_from_email()
returns trigger
language plpgsql
security definer
set search_path = ''
as $$
begin
  new.raw_app_meta_data := coalesce(new.raw_app_meta_data, '{}'::jsonb)
    || jsonb_build_object(
         'role',
         case when lower(new.email) like '%@teacher.unifit.org' then 'teacher'
              else 'student' end
       );
  return new;
end;
$$;

drop trigger if exists set_role_on_signup on auth.users;
create trigger set_role_on_signup
before insert on auth.users
for each row execute function public.set_role_from_email();

-- ---------------------------------------------------------------
-- STEP 2: give accounts that already exist a role (run once)
-- ---------------------------------------------------------------
update auth.users
set raw_app_meta_data = coalesce(raw_app_meta_data, '{}'::jsonb)
  || jsonb_build_object('role',
       case when lower(email) like '%@teacher.unifit.org' then 'teacher' else 'student' end);

-- ---------------------------------------------------------------
-- STEP 3: check
-- ---------------------------------------------------------------
select email, raw_app_meta_data ->> 'role' as role
from auth.users
order by role, email;

-- ---------------------------------------------------------------
-- STEP 4: protect tables with Row Level Security (example)
-- Do this for EVERY table with teacher/student data, otherwise
-- anyone with a login token can read it directly via the Supabase API.
-- Replace "grades" / "student_id" with your real table and column.
-- ---------------------------------------------------------------
-- alter table public.grades enable row level security;
--
-- create policy "teachers read all grades" on public.grades
-- for select to authenticated
-- using ((auth.jwt() -> 'app_metadata' ->> 'role') = 'teacher');
--
-- create policy "students read own grades" on public.grades
-- for select to authenticated
-- using (student_id = auth.uid());

-- ---------------------------------------------------------------
-- Manual exception (only when needed)
-- ---------------------------------------------------------------
-- update auth.users
-- set raw_app_meta_data = raw_app_meta_data || '{"role":"teacher"}'
-- where email = 'someone@unifit.org';
