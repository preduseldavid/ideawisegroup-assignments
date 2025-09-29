# Assignments Overview

This repository contains:

- `interview/`: MySQL schema and seed (`interview_data.sql`) for the API assignment.
- `interview_api/`: Symfony 6.4 JSON API implementation (PHP 8.4) for filtering users.
- `quiz_1.php`: Unique permutations (handles duplicates) – CLI script.
- `quiz_2.php`: Balanced brackets validator – CLI script.

## Quick Start (API)

```bash
cd interview_api
# Start the stack (php-fpm, nginx, mysql). Seeds DB from ../interview/interview_data.sql
docker compose -f docker-compose.yml up -d --build

# Open Swagger UI (dev only)
open http://localhost:8080/api/docs

# Example request
curl "http://localhost:8080/api/users?is_active=1&user_type=1,2&per_page=5"
```

## Tests

```bash
cd interview_api
# Run test suite inside container
docker compose -f docker-compose.yml exec -T php php ./vendor/bin/phpunit
```

## Notes

- API docs at `/api/docs` (dev only).
- Endpoint: `GET /api/users` with filters `is_active`, `is_member`, `user_type`, `last_login_from`, `last_login_to`, pagination (`page`, `per_page`), and optional `cursor`.
- Responses include `ETag` and short `Cache-Control` for conditional GETs.
- See `interview_api/README.md` for full details (cursor examples, response schema, errors).
