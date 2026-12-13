# ShiftMatch

A small staffing API: companies post shifts, flex workers get matched and accept them,
and the approved hours are exported for payroll.

Work in progress.

## Run it

You only need Docker. The first time, run:

```
docker compose build
docker compose run --rm app composer setup
docker compose up -d
```

Then open http://127.0.0.1:8080/up. A green "Application up" page means it works.

## Demo data

`make seed` wipes the database and fills it with 2 companies, 30 workers and 20 shifts.
Accounts are `planner1@example.com`, `planner2@example.com` and `worker1@example.com` to
`worker30@example.com`. The password is always `password`.

## Everyday commands

If you have `make`, the left column is shorter. `make setup` runs the three commands above.

| Make | Without make |
|---|---|
| `make up` | `docker compose up -d` |
| `make down` | `docker compose down` |
| `make test` | `docker compose exec app composer test` |
| `make lint` | `docker compose exec app composer lint` |
| `make format` | `docker compose exec app composer format` |
| `make seed` | `docker compose exec app php artisan migrate:fresh --seed` |
| `make shell` | `docker compose exec app sh` |
| `make logs` | `docker compose logs -f` |

## Packages

Packages are stored in a Docker volume, not in your local `vendor` folder, because that is much
faster on Windows and macOS. After pulling changes to `composer.lock`, run:

```
docker compose exec app composer install
```

To give your editor a copy for autocomplete, run:

```
docker compose run --rm --user root -v "${PWD}/vendor:/export" app cp -r vendor/. /export
```
