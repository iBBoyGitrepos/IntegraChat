# 1. Callbacks / Health Check (callbacks.md)

## GET /api/health

* Description: Check system status
* Auth: None
* Response:

```json
{
  "status": "ok",
  "timestamp": "2026-02-18T00:00:00Z"
}
```

## GET /api/tenant-info

* Description: Fetch basic tenant info
* Auth: Tenant session
* Response:

```json
{
  "tenant_id": 123,
  "username": "example",
  "whatsapp_numbers": ["+920000000000", "+920000000001"]
}
```