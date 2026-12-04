# Adding users to Unifit

This manual explains how to give someone a Unifit login: how accounts work, how to add a student or a teacher, and what to do when something goes wrong.

You need access to the Unifit project in the Supabase dashboard. You do not need to write any SQL for the normal steps.

## How accounts work

A user exists in two places in Supabase:

| Where | What is stored | Who manages it |
|---|---|---|
| **Authentication → Users** (`auth.users`) | Email, password, role | Supabase Auth |
| **Table Editor → students** (`public.students`) | Student number, name, year, score, ... | Us |

The two are connected by the `auth_user_id` column in `students`. **You never fill this in yourself.** Database triggers do it automatically, based on the login's email address:

```
Student number 1523368741  →  login email u1523368741@unifit.org
```

When the login and the student row both exist, the trigger links them. It does not matter which one you create first.

The role is also set automatically when a login is created:

| Login email | Role |
|---|---|
| `{number}@teacher.unifit.org` | `teacher` |
| anything else | `student` |

> The triggers are already installed in the database (see `supabase/link_users.sql` and `supabase/roles.sql`). You do not need to run those files again to add users.

## Adding a student

### Step 1: add the student row

1. Open **Table Editor → students**.
2. Click **Insert → Insert row**.
3. Fill in `student_nr`, `full_name`, `year` and any other fields.
4. Leave `auth_user_id` **empty**.
5. Click **Save**.

### Step 2: create the login

1. Open **Authentication → Users**.
2. Click **Add user → Create new user**.
3. Fill in:
   - **Email:** `u` + the student number + `@unifit.org`, e.g. `u1523368741@unifit.org`
   - **Password:** a starting password for the student
   - Tick **Auto Confirm User** (otherwise the login page says the email is not confirmed)
4. Click **Create user**.

### Step 3: check

Open **Table Editor → students** and refresh. The student's `auth_user_id` column should now contain a code like `7d08faf3-1271-...`. That means the login is linked.

The student can now log in on the portal with their `u…@unifit.org` email and password, and lands on the student page.

## Adding a teacher

1. Open **Authentication → Users → Add user → Create new user**.
2. **Email:** `{number}@teacher.unifit.org`, e.g. `482910@teacher.unifit.org`
3. Set a password and tick **Auto Confirm User**.
4. Click **Create user**.

The account automatically gets the `teacher` role and lands on the teacher page after logging in.

> The `teachers` table is not linked to logins yet. Teacher accounts work for logging in, but there is no `auth_user_id` link to a row in `teachers`.

### Making an existing account a teacher

Only needed for accounts that do not follow the `@teacher.unifit.org` pattern. Run this in the **SQL Editor**, with the right email:

```sql
update auth.users
set raw_app_meta_data = coalesce(raw_app_meta_data, '{}'::jsonb) || '{"role":"teacher"}'
where email = 'someone@unifit.org';
```

The portal picks up the new role on the next page load. Database access rules (RLS) only see it after the user logs out and in again.

## Adding many students at once

1. Put the students in a CSV file with the same column names as the `students` table (`student_nr`, `full_name`, `year`, ...).
2. Open **Table Editor → students → Insert → Import data from CSV** and upload it.
3. Create the logins (step 2 above) for each student. They are linked automatically.

For a large group, the logins can be created with a script that uses the Supabase admin API instead of clicking through the dashboard. That script needs the `service_role` key and must only ever run on the server, never in a browser or in this repository.

## Removing a user

- **Delete the login** (Authentication → Users → select → Delete): the student can no longer log in. Their row in `students` and their data stay; `auth_user_id` becomes empty.
- **Delete the student row** (Table Editor → students): removes the student's data. Delete the login as well, or it stays as an unlinked account.

## Checking all accounts

Run this in the **SQL Editor** to see every student, their login and their role:

```sql
select s.student_nr, s.full_name, u.email, u.raw_app_meta_data ->> 'role' as role
from public.students s
left join auth.users u on u.id = s.auth_user_id
order by s.student_nr;
```

An empty `email` means that student has no linked login yet.

## Troubleshooting

| Problem | Cause | Fix |
|---|---|---|
| `auth_user_id` stays empty | The number in the email does not exactly match `student_nr` (typo, missing `u`, wrong domain). | Fix the email in Authentication → Users, then run step 4 of `supabase/link_users.sql` in the SQL Editor. |
| Login page says "email has not been confirmed" | **Auto Confirm User** was not ticked. | Authentication → Users → open the user → **Confirm email**. |
| Role is empty in the check query | The account was created before the role trigger was installed. | Set it with the `update auth.users ...` query above, using `"student"` or `"teacher"`. |
| A teacher lands on the student page | The email does not end in `@teacher.unifit.org`. | Set the role manually (see *Making an existing account a teacher*). |
| "Wrong credentials entered or invalid user" | Wrong email or password. | Check the email spelling, or set a new password in Authentication → Users. |
| "Too many incorrect login attempts" | The brute-force lockout kicked in. | Wait until the countdown ends, then try again. |

## Rules

- **Never put roles in user_metadata.** Users can edit that themselves. Roles only go in `app_metadata` (`raw_app_meta_data`).
- **Never put passwords in the `students` table.** Passwords only live in Supabase Auth. The old `password_hash` column will be removed.
- **Never share or commit the `service_role` key.** It bypasses all security rules.
