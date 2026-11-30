# DiarioASL

A small web app to track daily check-in / check-out hours during an **Alternanza Scuola Lavoro** (ASL, the Italian school-work alternance programme) placement.

Each day you log the times you arrive, leave, and take your break. The app keeps a running register, totals your hours, and exports the official attendance sheet (**Modello 7 – Foglio presenze**) as a PDF ready to be signed.

## Features

- **Login** with username and password (bcrypt-hashed passwords, JWT issued on login).
- **Dashboard** with one-tap registration of the current time for each of the six daily slots, or manual entry of a whole day.
- **Presenze (register)** to view, add, edit and delete any past day.
- **Hours summary** showing morning, afternoon and total hours worked.
- **PDF export** of the Mod. 7 attendance sheet via pdfmake.

### Daily time slots

| Code | Column               | Meaning           |
|------|----------------------|-------------------|
| `EM` | `entrata_mattino`    | Morning check-in  |
| `UM` | `uscita_mattino`     | Morning check-out |
| `PI` | `pausa_inizio`       | Break start       |
| `PF` | `pausa_fine`         | Break end         |
| `EP` | `entrata_pomeriggio` | Afternoon check-in |
| `UP` | `uscita_pomeriggio`  | Afternoon check-out |

## Tech stack

- **Frontend:** AngularJS 1.7.2 (ngRoute, ngCookies, ngTouch), Bootstrap 4.1, Font Awesome, SweetAlert2, bootstrap-datetimepicker, pdfmake
- **Backend:** plain PHP with `mysqli`, [firebase/php-jwt](https://github.com/firebase/php-jwt)
- **Database:** MySQL / MariaDB

## Project structure

```
index.html              App shell (loads scripts, defines ng-app "DiarioDiBordo")
application/            AngularJS bootstrap: routes, config, services, directives
modules/
  login/                Login view + controller
  dashboard/            Daily check-in/out, hours summary, PDF export (Mod. 7)
  presenze/             Full register: list, edit, delete days
  main/                 Navigation bar
server/
  config.php            DB connection, shared includes
  functions.php         Helpers (JSON responses, password hashing, ...)
  ws/                   HTTP endpoints (login, giornata, registro)
  wsMgr/                Business logic / SQL (userMgr, giornataMgr, registroMgr)
  script.php            One-off CSV import script (commented out)
  firebase/php-jwt/     JWT library
assets/                 CSS, images, vendored JS libraries
```

## API

All endpoints live under `server/ws/` and return JSON of the form `{ "success": bool, "messaggio": "..." }` or `{ "success": true, "dati": ... }`. The action is passed as an `action` parameter.

| Endpoint        | Method | `action`           | Purpose                                      |
|-----------------|--------|--------------------|----------------------------------------------|
| `login.php`     | POST   | `login`            | Authenticate, returns user + token           |
| `giornata.php`  | GET    | `getGiornata`      | Today's record                               |
|                 | GET    | `getGiornate`      | All records, oldest first                    |
|                 | GET    | `gth`              | Total hours worked                           |
|                 | POST   | `registra`         | Record a single slot (`turno`, optional `ora`) |
|                 | POST   | `registraGiornata` | Save a full day                              |
| `registro.php`  | GET    | `getGiornate`      | All records, newest first                    |
|                 | GET    | `getGById`         | One record by `id`                           |
|                 | GET    | `gth`              | Total hours worked                           |
|                 | POST   | `registraGiornata` | Insert/update a day                          |
|                 | POST   | `eliminaGiornata`  | Delete a day by `id`                         |

## Getting started

### Requirements

- PHP 7+ with the `mysqli` extension
- MySQL or MariaDB
- A web server serving the project root (Apache, nginx, or `php -S localhost:8000`)

### Setup

1. **Create the database** (the repo does not ship a schema; this is what the code expects):

   ```sql
   CREATE DATABASE diario;
   USE diario;

   CREATE TABLE utenti (
     id INT AUTO_INCREMENT PRIMARY KEY,
     nome VARCHAR(50),
     cognome VARCHAR(50),
     username VARCHAR(50) UNIQUE,
     password VARCHAR(255)
   );

   CREATE TABLE giornate (
     id INT AUTO_INCREMENT PRIMARY KEY,
     idUtente INT NOT NULL,
     giorno DATE NOT NULL,
     entrata_mattino VARCHAR(6),
     uscita_mattino VARCHAR(6),
     pausa_inizio VARCHAR(6),
     pausa_fine VARCHAR(6),
     entrata_pomeriggio VARCHAR(6),
     uscita_pomeriggio VARCHAR(6)
   );
   ```

2. **Configure the connection** in `server/config.php` (`$connectstr_dbhost`, `$connectstr_dbname`, `$connectstr_dbusername`, `$connectstr_dbpassword`).

3. **Set a secret key** in `server/define.php` (`SECRET_KEY`) used to sign JWTs.

4. **Create a user.** Passwords are stored as bcrypt hashes, so generate one first:

   ```bash
   php -r "echo password_hash('your-password', PASSWORD_BCRYPT), PHP_EOL;"
   ```

   then insert it into `utenti`.

5. **Run it**:

   ```bash
   php -S localhost:8000
   ```

   and open <http://localhost:8000>.

### Importing existing hours from CSV

`server/script.php` contains a commented-out importer for a `;`-separated CSV (see `server/kelvin.CSV`) with columns `date (dd/mm/yyyy); EM; UM; PI; PF; EP; UP` and times written as `8.40.00`. Uncomment it, adjust the DB settings, and run it once.

### Customising the PDF

The student, class, company and tutor details in the Mod. 7 export are hard-coded in `modules/dashboard/dashboardController.js` (`stampaModello7`). Edit them there for your own placement.

## Known limitations

This was built as a personal project and has not been hardened:

- The user ID is hard-coded to `1` in the endpoints, so it is effectively single-user.
- JWTs are issued at login but not yet verified by the API (`check_user()` is a stub).
- SQL queries are built by string interpolation and are not safe against SQL injection.
- DB credentials and the JWT secret live in source files; don't deploy as-is or publish them.
- AngularJS 1.x is end-of-life.

## License

No license specified. The bundled libraries (AngularJS, Bootstrap, pdfmake, php-jwt, etc.) keep their own licenses.
