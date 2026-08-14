# PHP JSON API

Plain PHP 8.4 REST starter. No framework. MySQL only.

## Endpoints

| Method | Path | Description |
|--------|------|-------------|
| GET | `/health` | Process + MySQL ping |
| GET | `/wip-sub-transfers` | Paginated `wip_sub_transfer` rows |
| GET | `/wip-sub-transfers/{id}` | Same list, filtered to one `id` |

### GET `/wip-sub-transfers`

Query: `limit` (default 25, max 500), `offset` (default 0). Optional exact filters: `id`, `organizationid`, `boxid`, `item_code`, `uom`, `from_subinventory_code`, `to_subinventory_code`, `status`.

Filter by id:

```bash
curl -s 'http://127.0.0.1:8080/wip-sub-transfers?id=42'
curl -s 'http://127.0.0.1:8080/wip-sub-transfers/42'
```


### GET `/wip-sub-transfers`

Query: `limit` (default 25, max 500), `offset` (default 0). Optional exact filters: `id`, `organizationid`, `boxid`, `item_code`, `uom`, `from_subinventory_code`, `to_subinventory_code`, `status`.


```json
{
  "items": [],
  "hasMore": false,
  "limit": 25,
  "offset": 0,
  "count": 22
}
```

`count` is this page’s row count. `hasMore` is true when another page exists.

```bash
curl -s 'http://127.0.0.1:8080/wip-sub-transfers?limit=25&offset=0'
```


Success (`200`):

```json
{
  "status": "ok",
  "timestamp": "2026-08-14T11:24:00+00:00",
  "php": "8.4.22",
  "database": "ok"
}
```

If MySQL cannot be reached: HTTP `503`, `"status": "error"`, `"database": "unavailable"`.

Unknown routes: HTTP `404` `{ "error": "Not found" }`.

## Setup

```bash
composer install
cp .env.example .env
# set MYSQL_* to your server
composer serve
```

```bash
curl -s http://127.0.0.1:8080/health
```

Point Apache/nginx document root at `public/`.

## Production (`apps.karam.in/workflow`)

Deploy the project to `/www/wwwroot/apps.karam.in/workflow`. Set `APP_BASE_PATH=/workflow` in `.env`. Reload nginx after copying the `/workflow` block from `apps.conf`.

| Method | URL |
|--------|-----|
| GET | `https://apps.karam.in/workflow/health` |
| GET | `https://apps.karam.in/workflow/wip-sub-transfers` |
| GET | `https://apps.karam.in/workflow/wip-sub-transfers/42` |


## Tests

```bash
composer test
```
