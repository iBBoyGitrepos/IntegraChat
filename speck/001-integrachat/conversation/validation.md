# 2. Conversation Validation (validation.md)

## Purpose

Ensure structured data collected from customer matches tenant-defined schema.

### Validation Steps:

1. For each custom field:

   * Check `required` flag
   * Validate data type (string/number/boolean/date/enum)
   * Apply max_length if applicable
   * Apply regex or other validation_rules
2. AI agent flags missing or invalid fields
3. Store validation result in `customer_structured_data.ai_meta_json`

### Response Example:

```json
{
  "field_status": {
    "full_name": "valid",
    "age": "invalid",
    "maslak": "missing"
  },
  "overall_status": "incomplete"
}
```