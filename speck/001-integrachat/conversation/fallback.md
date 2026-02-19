# 3. Fallback Strategy (fallback.md)

## Purpose

Handle unexpected or incomplete customer inputs.

### Scenarios:

* Customer sends unrecognized text
* Missing required fields
* Message format invalid
* AI mapping fails or uncertain

### Strategy:

1. AI prompts customer for missing info:

   * Friendly message
   * Provide examples
   * Specify format (e.g., age: numeric, phone: +92XXXXXXXXXX)
2. Store raw message for audit
3. Retry AI mapping after new input
4. If retries exceed limit → mark conversation as `waiting_tenant`
5. Tenant may manually correct or continue conversation

### Example:

```json
{
  "message": "We could not detect your age. Please reply in numeric format, e.g., 25",
  "conversation_status": "ai_processing",
  "retry_count": 2
}
```