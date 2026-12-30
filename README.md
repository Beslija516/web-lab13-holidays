# Public holidays

![CI](https://github.com/Beslija516/web-lab13-holidays/actions/workflows/ci.yml/badge.svg)

**Live:** https://web-lab13-holidays-production-5fa3fa08.up.railway.app

Choose a country and a year and the app lists the public holidays, marks the ones that fall on a weekend and
counts the days to the next one. The PHP backend (`/api/holidays.php?country=BA&year=2027`) gets the data from the
[Nager.Date](https://date.nager.at/) API; the browser only talks to the backend.

## Run it locally

```bash
composer install
php -S localhost:8000 -t public      # open http://localhost:8000
vendor/bin/phpunit                   # the unit tests
```

## How it is deployed

- GitHub Actions (`.github/workflows/ci.yml`) runs the tests on every push to `main` and on every pull request.
- Railway builds the `Dockerfile` and deploys `main` only after the CI checks are green (*Wait for CI*).
- `/api/health.php` shows which commit is live.

## Red run (not deployed)

https://github.com/Beslija516/web-lab13-holidays/actions/runs/52770068819

Commit `f27acc7` broke a test on purpose. Railway skipped it and the live app stayed on `973f23b`.
