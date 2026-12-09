# Member 2: Authentication and Profile Management

This addition implements the Member 2 routes using the existing SQL Server schema. It adds no tables and does not change the projects, proposals, payments, reviews, or administration modules.

## Files added

- `auth/register.php` — registers Freelancer and Client accounts.
- `auth/login.php` — checks active accounts and verifies password hashes.
- `auth/logout.php` — ends a session through a CSRF-protected POST request.
- `includes/session.php` — session cookie settings, CSRF tokens, escaping, and flash messages.
- `includes/auth.php` — shared login/role guards.
- `profile.php` — edits the signed-in user's freelancer or client profile.
- `assets/css/auth.css` — responsive styles for the authentication and profile pages.

## Existing database tables used

Registration creates a row in `Users` and its matching row in `Freelancers` or `Clients` in one transaction. The database's existing unique email constraint and profile `UserID` foreign keys remain in force. The posted account type is restricted to Freelancer or Client, so the public form cannot create Admin or Manager accounts.

Freelancer and client profile updates use the `UserID` in the signed-in session, never an ID supplied by the browser. Database values are written with prepared PDO statements and escaped before display.

## Run and check locally

1. Merge these files into the root of your existing `AI-Freelancing-Platform` checkout. Keep your teammates' files and do not replace the database scripts.
2. Confirm `config/db.php` connects to the SQL Server instance that contains `SkillBridgeAI_DB`.
3. Start the PHP server from the project root and open `/auth/register.php`.
4. Register one Freelancer and one Client using fresh email addresses. The sample `DEMO_HASH_...` values are placeholders and cannot be used to log in.
5. Log in with each account, edit its profile, refresh the page to check the saved values, then log out.
6. Confirm that a logged-out visitor is redirected from `/profile.php`, and that a Freelancer cannot change or view a Client profile by changing form values.
7. Try a duplicate email, mismatched passwords, a short password, and an invalid role. Each should be rejected with a user-friendly message.

The registration form requires a 12-character password. `PASSWORD_DEFAULT` is used, and the matching password hash is stored in the existing `Users.PasswordHash` field. A successful login regenerates the session ID. Session cookies use HttpOnly and SameSite=Lax; Secure is enabled when the app is accessed through HTTPS.

## Scope and known limits

This coursework implementation does not provide email verification, password reset, multi-factor authentication, login rate limiting, or Admin/Manager dashboards. Keep those out of Member 2's scope unless the group agrees to extend the project.

## AI and external-source disclosure

This draft was generated with OpenAI Codex assistance. The coursework brief says AI use must be declared and that AI-generated code for learning must not be submitted as the student's own work. Check the permitted category with the module guidance, understand and independently review every line, and complete the required declaration before deciding whether any of this draft may be included in the submitted project. If the applicable category does not permit inclusion, use the files only to learn from and write your own implementation.

The implementation follows official PHP documentation for [`password_hash`](https://www.php.net/manual/en/function.password-hash.php), [`password_verify`](https://www.php.net/manual/en/function.password-verify.php), [`password_needs_rehash`](https://www.php.net/manual/en/function.password-needs-rehash.php), [sessions](https://www.php.net/manual/en/session.security.php), and [session cookie settings](https://www.php.net/manual/en/function.session-set-cookie-params.php). The database access uses the existing PDO_SQLSRV connection pattern documented by [Microsoft](https://learn.microsoft.com/en-us/sql/connect/php/connecting-to-the-server?view=sql-server-ver17).
