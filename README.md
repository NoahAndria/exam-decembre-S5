# FlightPHP task manager

## Run

Follow the [local startup guide](../README.md) to install dependencies, prepare the SQLite database and run the server.

Client login uses `client.mail` and checks the password against `client.mdp_hash`.
The demo addresses are `client1@example.com`, `client2@example.com`, and
`client3@example.com`, with the password `test`. Telephone numbers remain text to preserve leading zeros.
Password reset messages are written as HTML in `inbox-simulation` outside the web root.
Each link expires after 30 minutes and can be used once.
The public landing page is at `/` and registration is at `/inscription`.
Clients arrive at `/client/departs` after signing in or registering.
The departures list supports category and circuit filters, text search on the
circuit, brand, or registration, and sorting by departure date or price. The GET
parameters `categorie`, `circuit`, `recherche`, and `tri` keep selections in the URL
so reloading, sharing the link, or using browser history restores the same list.
For example: `/client/departs?categorie=2&circuit=1&recherche=Majunga&tri=prix`.
An empty result explains that no departure matches and offers a reset link.
Client logout submits to `/client/logout`. Client sessions do not grant backoffice
access; signing into either area replaces the previous login.

Backoffice accounts:

| Email | Password | Role | Redirect |
| --- | --- | --- | --- |
| admin@example.com | Admin123! | ADMIN | /admin-page |
| user@example.com | User123! | USER | /user-page |
| user2@example.com | User123! | USER | /user-page |

The backoffice sidebar links to circuit creation at `/backoffice/circuits/create`
and the list at `/backoffice/circuits`. Each row has a Modify link to its edit form.
Both backoffice roles can create and edit circuits; client sessions cannot access
these pages. Circuit forms require a unique label of 1–200 characters, a positive
integer duration in minutes, and an integer price in ariary of zero or more.
Changes preserve the circuit ID and its existing vehicle assignments and reservations.

Vehicle creation and listing are available from the same sidebar at
`/backoffice/vehicules/create` and `/backoffice/vehicules`. Each vehicle can be edited
with its registration, existing brand and category, Wi-Fi, and availability.
Registration numbers must be unique regardless of case. Both backoffice roles can
set the number of seats. Edits keep the vehicle ID, circuit assignments, and reservations.

The Clients sidebar link opens `/backoffice/clients`, with a Modify button for each
client. Both backoffice roles can edit the name and unique telephone number at
`/backoffice/clients/{id}/edit`. Phone numbers remain text, including leading zeros
and any entered formatting; the updated number is used for login. Passwords and
reservations are preserved, and password hashes are never included in these pages.

The Réservations sidebar link opens `/backoffice/reservations` for both backoffice
roles. It lists every reservation with its client, departure, vehicle, seats, and
status. New reservations default to `envoye`; Annuler changes the status to `annule`
without deleting the booking. Cancelled reservations release their seats, remain
visible in the client's history, and cannot be restored by replaying their confirmation.

Only administrators see the Dashboard sidebar link and can open
`/backoffice/dashboard`. It displays all reservations, reservations created today
in Madagascar time (both counts include cancellations), and total revenue from
`envoye` reservations: seats × the circuit's current price, excluding cancellations.
Booking prices are not stored separately, so changing a circuit price also changes
the displayed revenue for earlier reservations. Empty totals display zero.

These are public development credentials; remove these accounts before deployment.
Keep databases with real user data out of commits.

## Rebuild a fresh database

To create a separate SQLite database from the SQL files (requires the `sqlite3` CLI):

```sh
sqlite3 -bail sql/tasky-new.db < sql/schema.sql
sqlite3 -bail sql/tasky-new.db < sql/seed.sql
```

Point the config's `database.path` at the new file to use it. `schema.sql` contains
only tables and indexes, including `active` and `completion_date`. `seed.sql` contains
the roles, development accounts, three demo tasks, a pagination task with 35 subtasks,
and service bus demo data. The bus tables are also defined in `schema.sql`.
Run the seed once on a fresh database; it is not safe to repeat. These files initialize
new databases and do not migrate existing SQLite schemas or live MySQL data.

Admins see a Users sidebar link at `/admin/users`, with one Activate/Deactivate
button per account. Your own button is disabled to prevent locking yourself out.
Inactive accounts cannot log in, and existing sessions lose access on their next
request. The user list never selects password hashes.

## Follow the flow

`app/config/bootstrap.php` starts the session. `app/config/services.php` registers
Flight's `SimplePdo`, and `app/config/routes.php` maps URLs to controllers.
Controllers validate requests and call the models in `app/models`; SQL and database
operations live in those models. The models also keep transaction boundaries for
database changes, reservation capacity checks, and soft deletion rules.
`AuthController` reads the form, calls `AuthService` and stores the authenticated
user's ID, email and role in the session. The `User` model loads the user and role
with a prepared SQL query. Passwords are checked with `password_verify()`.
`ClientAuthController`, `ClientAuthService`, and the `Client` model handle the client
login in the same way, storing only the client's ID, name, and telephone number.

`HomeController` checks the session and role before displaying either protected
URL. Both URLs show the user's ID, email and role in `app/views/home.php` after login.
The shared sidebar in `app/views/partials/sidebar.php` links to My account and Tasks,
and includes logout. `/tasks` shows the shared task list in `app/views/tasks/index.php`.
Every logged-in user can view every task. Clicking a title opens `/tasks/{id}`;
`TaskController`, `Task`, and `TaskDetail` load its details for `app/views/tasks/details.php`.
Each detail belongs to one task through `task_details.task_id`.
Every logged-in user can add, edit, complete and delete shared tasks. Add buttons
open a dialog with one name field. Names are validated on the server as nonempty
text of up to 200 characters. Deletion requires a confirmation dialog and a POST.
Subtasks are fetched ten at a time on both the detail and edit pages. Save updates
the task name and the current page of subtask names; save before changing edit pages.
Checking a subtask sets `completion_date` to the current UTC time; unchecking clears
it. A task is done when it has at least one subtask and every subtask is complete,
including subtasks on other pages. Adding an unfinished subtask reopens the task.

The included database already has completion tracking. For an older SQLite database
missing `completion_date`, back it up and run this migration once:

```sh
sqlite3 -bail sql/tasky.db <<'SQL'
BEGIN TRANSACTION;
ALTER TABLE task_details ADD COLUMN completion_date TEXT DEFAULT NULL;
CREATE INDEX IF NOT EXISTS idx_task_details_task ON task_details (task_id, id);
COMMIT;
SQL
```

For a legacy users table missing `active`, back it up and run once:

```sh
sqlite3 -bail sql/tasky.db "ALTER TABLE users ADD COLUMN active BOOLEAN NOT NULL DEFAULT TRUE CHECK (active IN (FALSE, TRUE));"
```

Fresh databases initialized with `schema.sql` and `seed.sql` include a task named
`Pagination test (35 subtasks)` for testing the four pagination pages.

The backoffice login is at `/backoffice/login` (GET and POST). The login form is in
`app/views/auth/login.php`. The shared CSS is in `public/css/app.css`.
`public/js/login-validation.js` checks email format with `verifyIfMail(input)`
and checks for a nonempty password with `verifyPassword(input)` before submission.
Logout uses a POST form. Forms include a session token, and login renews the
session ID. Client registration uses a name, telephone number, and hashed password.

## Check

```sh
composer test
```

The smoke test checks the configured database connection and integrity, then imports
the SQLite SQL files into an isolated in-memory database to check
password verification, client and backoffice login/logout, redirects, session isolation,
role protection, admin user toggles,
inactive login/session rejection, task lists,
task details, empty states, HTML escaping, task/subtask creation, atomic edits,
delete confirmation, completion dates, pagination, and the schema/seed separation.
It does not modify your configured database.
Open `tests/login-validation.html` in a browser to run the JavaScript checks.
# exam-decembre-S5
