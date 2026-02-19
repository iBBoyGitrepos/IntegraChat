# 001-integrachat/security.md

## Security Architecture Overview

Security layers:

1. Application Security
2. Tenant Isolation
3. Webhook Validation
4. Data Protection
5. Abuse Prevention

---

## 1. Application Security

### Account Creation Model

User registration is simple:

* Username
* Password

After registration:

* User immediately gets access to dashboard.
* WhatsApp configuration is optional during signup.
* If skipped, user can configure later inside dashboard settings.

Configuration wizard (optional step during registration):

* WhatsApp Phone Number ID
* Access Token
* Verify Token

System must allow skipping configuration without blocking account creation.

---

### Authentication & Session Security

* Password hashing (bcrypt)
* Session regeneration after login
* CSRF protection (form tokens)
* Input validation & sanitization
* Login rate limiting
* Secure session cookies (HttpOnly, Secure in production)

---

## 2. Tenant Isolation

Every table containing customer data MUST include:

* tenant_id (indexed)

All queries must filter by tenant_id.
No cross-tenant joins without explicit control.

---

## 3. WhatsApp Webhook Security

* Verify Token validation (GET)
* Validate X-Hub-Signature-256 header
* Reject unknown phone_number_id
* Rate limit incoming requests

---

## 4. Encryption Strategy

Sensitive fields encrypted using:

* AES-256-CBC
* MASTER_ENCRYPTION_KEY

Encrypted fields:

* WhatsApp Access Token
* Future API keys

---

## 5. Abuse & Spam Protection

* Rate limit per customer phone
* Basic bot detection rules
* Configurable message threshold
* Optional OTP verification (future enhancement)

---

## 6. Logging Rules

Allowed to log:

* Message IDs
* Phone numbers (masked)
* Timestamps

Never log:

* Access tokens
* Decrypted secrets
* Raw passwords