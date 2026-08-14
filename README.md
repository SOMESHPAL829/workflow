# PHP JSON API

Plain PHP 8.4 REST starter. No framework. MySQL only.

## Endpoints

| Method | Path | Description |
|--------|------|-------------|
| GET | `/health` | Process + MySQL ping |
| GET | `/wip-sub-transfers` | Paginated `wip_sub_transfer` rows |

### GET `/wip-sub-transfers`

Returns only rows with `sendToOracle = 0` and `get_date` in the last 3 days. After the response is built, those returned rows are updated to `sendToOracle = 1`.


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

## Tests

```bash
composer test
```
