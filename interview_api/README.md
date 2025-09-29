# Interview Users API (Symfony 6.4, PHP 8.4)

Dockerized JSON API that queries the provided MySQL `test_users` table with filters:
- `is_active` (boolean)
- `is_member` (boolean)
- `last_login_at` range via `last_login_from`, `last_login_to` (ISO8601)
- `user_type` (multiple values, comma-separated or repeated)
- Pagination: `page` and `per_page` (max 100)
- Cursor: optional `cursor` (keyset pagination using the last `id`)

## Prerequisites
- Docker Desktop

## Quick start

From the repository root:

```bash
cd interview_api
# Build and start the stack (php-fpm, nginx, mysql 5.7). Seeds DB from ../interview/interview_data.sql
docker compose -f docker-compose.yml up -d --build

# Clear cache (optional during local dev)
docker compose -f docker-compose.yml exec -T php php bin/console cache:clear --no-warmup
```

Nginx serves the app at `http://localhost:8080`.

## API Docs
- Swagger UI: `http://localhost:8080/api/docs`

## Endpoint
- GET `/api/users`

### Query parameters
- `is_active`: boolean (e.g. `1`, `true`, `0`, `false`)
- `is_member`: boolean
- `user_type`: either comma-separated string (e.g. `1,2`) or repeated parameter (e.g. `user_type=1&user_type=2`)
- `last_login_from`: ISO8601 datetime (e.g. `2020-01-01T00:00:00Z`)
- `last_login_to`: ISO8601 datetime
- `page`: integer (default 1)
- `per_page`: integer (default 20, max 100)
- `cursor`: integer (optional). When provided, keyset pagination is used (`id > cursor`) and `page` offset is ignored.

### Examples
```bash
# Active users of types 1 or 2, 5 per page
curl "http://localhost:8080/api/users?is_active=1&user_type=1,2&per_page=5"

# Members logged in between two dates
curl "http://localhost:8080/api/users?is_member=true&last_login_from=2020-01-01T00:00:00Z&last_login_to=2020-12-31T23:59:59Z"

# Conditional GET using ETag
etag=$(curl -sI "http://localhost:8080/api/users?is_active=1&user_type=1,2&per_page=2" | awk -F': ' '/^ETag:/{print $2}' | tr -d '\r')
curl -i -H "If-None-Match: $etag" "http://localhost:8080/api/users?is_active=1&user_type=1,2&per_page=2"

# Cursor pagination ("load more" style)
first=$(curl -s "http://localhost:8080/api/users?per_page=3" | jq -r '.meta.next_cursor')
curl -s "http://localhost:8080/api/users?cursor=$first&per_page=3"
```

### Response schema
```json
{
  "meta": {
    "total": 123,
    "page": 1,
    "per_page": 20,
    "next_cursor": 280
  },
  "data": [
    {
      "id": 280,
      "username": "test_280_user",
      "email": "test_280@tnc.com",
      "is_member": true,
      "is_active": true,
      "user_type": 1,
      "last_login_at": "2020-10-19T11:54:32+00:00",
      "created_at": "2009-02-05T12:03:29+00:00",
      "updated_at": "2022-06-24T11:58:13+00:00"
    }
  ]
}
```

### Error responses
- 400 Bad Request when query validation fails (e.g., `per_page > 100`).
```json
{ "error": "Invalid request", "details": "perPage: This value should be 100 or less." }
```

### Caching
- Responses set `Cache-Control: public, max-age=30` and an `ETag` hash of the payload.
- Conditional GET supported via `If-None-Match` (returns 304 when unchanged).

## Implementation Notes
- Framework: Symfony 6.4
- ORM: Doctrine ORM 3.x
- DB: MySQL 5.7 (container), database `app` auto-seeded from `../interview/interview_data.sql`
- Entity: `App/Entity/TestUser` mapped to `test_users`
- Repository: `App/Repository/TestUserRepository::findByFilters()` builds optimized query with filters and paginates
- Controller: `App/Controller/UserController` returns JSON
- Parser: `App/Service/UserQueryParser` parses/normalizes query params (booleans, CSV arrays, dates)
- Validation: `App/Factory/UserQueryFactory` builds `App/DTO/UserQuery` and validates via Symfony Validator
- OpenAPI: NelmioApiDocBundle, Swagger UI at `/api/docs`

## Tests
Run unit tests inside the php container:
```bash
docker compose -f docker-compose.yml exec -T php php bin/phpunit
```

## Notes
- Authentication is not required.
- Doctrine Migrations bundle is disabled to avoid version conflicts; database is seeded via docker init SQL.
