# 001-integrachat/config.md

## Configuration Strategy

IntegraChat uses a layered configuration model:

1. System-Level Configuration (.env)
2. Tenant-Level Configuration (database, encrypted)
3. Runtime Configuration (resolved per request)

---

## 1. System-Level (.env)

Used for:

* Database connection
* Master encryption key
* Global AI defaults
* Rate limiting defaults
* Application environment

System-level config MUST NOT contain tenant WhatsApp credentials.

---

## 2. Tenant-Level Configuration (Database)

Stored per tenant:

* WhatsApp Phone Number ID
* WhatsApp Access Token (encrypted)
* Webhook Verify Token
* Business Display Name
* AI behavior preferences
* Custom field schema definitions

Encryption flow:

* Encrypt before insert
* Decrypt only during API call
* Never log decrypted tokens

---

## 3. AI Configuration Model

Global defaults:

* Model: gpt-neo
* Tone: hybrid
* Default language: Urdu

Tenant override (future phase):

* Tone preference
* Auto-reply enable/disable
* AI strict validation mode