# Linktree Clone

This app lets a person make a public profile page with a list of links.

It has a website, a backend, and a database. Docker Desktop runs all three.

## What you need

- Docker Desktop, installed and running

You do not need to install PHP, Node.js, or Postgres on your computer.

## Start the app

Open a terminal in this folder.

Copy the example settings files:

```
copy .env.example .env
copy backend\.env.example backend\.env
copy frontend\.env.example frontend\.env
```

The copied files already contain dummy local values. You can leave them as they are.

Build the containers:

```
docker compose -f compose.dev.yaml build
```

Start the containers:

```
docker compose -f compose.dev.yaml up -d
```

Install the backend packages:

```
docker compose -f compose.dev.yaml exec workspace composer install
```

Create the database tables:

```
docker compose -f compose.dev.yaml exec workspace php artisan migrate --force
```

Load the starter data. Do this before you create a user:

```
docker compose -f compose.dev.yaml exec workspace php artisan db:seed --force
```

The first build and the package install can take several minutes.

## Open the app

- Website: http://localhost:3000
- Register: http://localhost:3000/register
- Login: http://localhost:3000/login
- Backend: http://localhost:8000

The backend address should show `{"Laravel":"11.3.1"}`.

## Create a user

1. Open http://localhost:3000/register
2. Fill in the form.
3. Use a password with at least 8 characters, including an uppercase letter, a lowercase letter, a number, and one of these symbols: `@$!%*?&`
4. Click **Sign Up**.

Example dummy account:

- First name: Dummy
- Last name: User
- Username: dummyuser
- Email: dummy.user@example.com
- Password: DummyPass1!

After you sign up, click **Add Link** on the dashboard and enter a web address. Then click the title on the link's card and type a name. A link without a name does not show on your public page.

Then open the public page:

http://localhost:3000/dummyuser

To log in later, open http://localhost:3000/login and use the same email and password.

## Stop the app

```
docker compose -f compose.dev.yaml down
```

This stops the containers. Your database data stays.

## Erase the app data

```
docker compose -f compose.dev.yaml down -v
```

This stops the containers and deletes the database volume.

## Optional settings

These settings are not needed to start the app, register, log in, add a link, or view a public profile.

### Google and Facebook login

Leave these empty unless you have real app keys:

- `GOOGLE_CLIENT_ID`
- `GOOGLE_CLIENT_SECRET`
- `FACEBOOK_CLIENT_ID`
- `FACEBOOK_CLIENT_SECRET`

Without those keys, email and password login still works. Google and Facebook login will not work.

### S3 uploads

Leave the `AWS_` values empty unless you use Amazon S3.

The default setting is local file storage. S3 is not used unless you change `FILESYSTEM_DISK` and add S3 keys.

### Mail

The default mail setting writes messages to the log. It does not send real email.

Password reset and other mail features will not arrive in an inbox unless you set a real mail service.

## If a port is already in use

If port 3000, 8000, or 5432 is already used, change these values in `.env`:

- `FRONTEND_PORT`
- `NGINX_PORT`
- `POSTGRES_PORT`

Then change the matching `localhost` addresses in `backend/.env` and `frontend/.env`.
