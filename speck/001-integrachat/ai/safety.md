# 6. Safety & Governance (safety.md)

## 1. Tenant Isolation

* Every AI request includes tenant_id
* Templates scoped per tenant
* No cross-tenant memory

## 2. Prompt Injection Protection

Before AI call:

* Remove override attempts
* Ignore "ignore previous instructions"
* Strip suspicious system-like patterns

## 3. Output Validation

After AI response:

* Validate JSON format
* Enforce schema rules
* Enforce max length
* Reject hallucinated placeholders

## 4. Retry & Fallback

If AI fails:

* Retry once
* If still invalid → use fallback template
* Mark conversation waiting_tenant

## 5. Audit Logging

Store:

* Model name
* Prompt hash
* Response hash
* Token usage
* Template used
* Timestamp

No raw API keys stored.

## 6. Human Override

Tenant can:

* Edit reply before sending
* Disable AI per conversation
* Disable templates per conversation
* Disable AI globally