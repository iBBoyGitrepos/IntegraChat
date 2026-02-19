# API Reference — IntegraChat

This document defines all REST/HTTP endpoints for the IntegraChat SaaS Platform.

All APIs follow:

* JSON request/response format
* HTTPS only
* Tenant authentication via session or API token
* Rate limiting per tenant

## 5. Notes & Additions

* Optional endpoints can be added for:

  * Listing conversations `/api/conversations/list`
  * Fetching messages `/api/messages/list`
  * Managing dynamic fields `/api/custom-fields`
  * AI meta info `/api/ai/meta`
* All endpoints must enforce tenant_id isolation
* All input validated & sanitized