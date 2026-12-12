# PostFlow on Hostinger (no command line)

The ready-made package `PostFlow-Hostinger.zip` has two folders:

- `postflow/`: the app, with its libraries, a ready SQLite database (`database/database.sqlite`) and `.env`.
- `public_html/`: the website files (`index.php` finds the `postflow/` folder next to it).

Layout on the host, inside `domains/your-domain.com/`:

```
domains/your-domain.com/
  postflow/       <- the app (not reachable from the web)
  public_html/    <- the website
```

## Steps

1. **PHP 8.3**: hPanel > your site > Advanced > PHP Configuration, pick PHP 8.3 or newer.
2. **Upload**: hPanel > File Manager > `domains` > your domain folder (the one containing `public_html`).
   Upload `PostFlow-Hostinger.zip` there, right-click > Extract, then delete the ZIP.
3. **Address**: open `postflow/.env` (right-click > Edit) and set `APP_URL=https://your-domain.com`. Save.
4. **HTTPS**: hPanel > Security > SSL must be active, and turn on "Force HTTPS".
5. **Cron job** (reminders): hPanel > Advanced > Cron Jobs > Custom, every minute:
   `/usr/bin/php /home/uXXXXXXXXX/domains/your-domain.com/postflow/artisan schedule:run >/dev/null 2>&1`
   (the exact folder path is shown at the top of File Manager). If the host's default PHP is older than 8.3,
   use the PHP 8.3 binary shown on the Cron Jobs page instead of `/usr/bin/php`.
6. **Log in**, then change the passwords in **Settings**.
7. **Phone**: open the address, "Add to home screen", open **Today**, tap **Turn on** for notifications.

## Email reminders

Create a mailbox in hPanel > Emails, then in `postflow/.env` set `MAIL_MAILER=smtp`, `MAIL_HOST=smtp.hostinger.com`,
`MAIL_PORT=465`, `MAIL_SCHEME=smtps`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS` (the same mailbox).

## Backups

Your data is one file: `postflow/database/database.sqlite`. Download a copy from File Manager now and then.
Brand logos are in `public_html/storage/`.

## Updating the code later

Upload the new `postflow/` files over the old ones but never overwrite `.env` or `database/database.sqlite`.
