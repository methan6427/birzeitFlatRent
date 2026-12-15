# Hosting Birzeit Flat Rent on InfinityFree

InfinityFree gives free PHP + MySQL hosting with no card. These steps put this repo online as a
public demo. Allow about 30 minutes; new accounts and databases can take a few minutes to activate.

## 1. Create the account and the site

1. Sign up at https://www.infinityfree.com and confirm your email.
2. In the client area, choose **Create Account** and pick a free subdomain
   (for example `birzeitflatrent.rf.gd`). Keep the hosting account password it shows: the database
   uses the same password.
3. Wait until the account shows as **Active**.

## 2. Create the database

1. Open the account's **Control Panel** → **MySQL Databases**.
2. Create a database named `flatrent`. Its full name gets a prefix, for example
   `if0_12345678_flatrent`.
3. Write down the four values from **MySQL Details** in the client area: hostname
   (`sqlXXX.infinityfree.com`, not `localhost`), database name, username (`if0_12345678`) and password.

## 3. Import the tables and demo data

`mainDB.sql` starts with two lines that only work on your own XAMPP:

```sql
CREATE DATABASE IF NOT EXISTS project_ofWeb;
USE project_ofWeb;
```

InfinityFree does not let you create databases from SQL, so:

1. Make a copy of `mainDB.sql`, open the copy and delete those two lines. Save it.
2. In **MySQL Databases**, click **phpMyAdmin** next to the new database.
3. Choose the database on the left, then **Import** → choose the edited copy → **Go**.
4. Check that the tables `users`, `accounts`, `flats`, `flat_photos`, `rentals`, `messages` and
   `appointments` exist.

## 4. Upload the files

Upload into the `htdocs` folder, through the control panel's **Online File Manager** or an FTP
client such as FileZilla (host, username and password are under **FTP Details** in the client area).

Upload:

- every `.php` file in the repo root
- `css/`, `includes/`, `uploads/` (with `uploads/profiles/`)

Do **not** upload:

- `.git/`, `.idea/`
- `mainDB.sql`, `DEPLOY.md`, `README.md`
- `localhost _ 127.0.0.1 _ phpMyAdmin 5.2.1.html` and its `_files` folder (a saved phpMyAdmin page)

If InfinityFree put a placeholder file in `htdocs` (such as `index2.html`), delete it so
`index.php` is the home page.

The files must sit directly in `htdocs`, not in a subfolder: the stylesheet and logo paths assume the
site root.

## 5. Add the database settings on the server

1. In `htdocs/includes/`, copy `config.local.example.php` to `config.local.php`.
2. Edit `config.local.php` in the File Manager and fill in the four values from step 2.3.

This file holds the password, so it stays on the server only. `.gitignore` keeps it out of git.

## 6. Check it

Open the site and:

- the home page loads with styles and the logo
- search shows flats with photos
- you can log in with a seeded demo account (`manager@birzeitflatrent.com`,
  `owner@birzeitflatrent.com` or `customer@birzeitflatrent.com`, password `password`)
- you can register a new customer and then log in with it

Optional: turn on the free SSL certificate under **SSL/TLS** in the client area so the site
opens over `https://`.

## Good to know

- **Everyone can use the demo accounts.** Their passwords are in this public repo. To reset the demo
  data, import the edited SQL file again: it drops and recreates the tables.
- **Errors.** If a page says it cannot reach the database, one of the four values in
  `config.local.php` is wrong; the hostname is the usual culprit. Details go to the server error log,
  not the page.
- **Bots see a check page.** InfinityFree serves a JavaScript check before the site, so link checkers
  and `curl` get a challenge page. Browsers are not affected.
- **Inactivity.** Free accounts that get no visits for a long time can be suspended. Log in to the
  client area now and then.
