# TempestPHP + FrankenPHP

This repository is a minimal TempestPHP application configured to run on [FrankenPHP](https://frankenphp.dev/) using Docker.

It gives you an instant modern PHP dev stack with:
- PHP 8.4 (FrankenPHP runtime)
- Composer + common PHP extensions (pdo_mysql, intl, gd, zip, redis, pcntl)

---
## Build & Run
First build and start the FrankenPHP container:
```bash
docker compose up --build -d
```
Logs (follow mode):
```bash
docker compose logs -f php
```

The app should now be available at http://localhost
