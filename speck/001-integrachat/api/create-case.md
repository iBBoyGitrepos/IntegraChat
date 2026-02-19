# 2. Create Case / Conversation (create-case.md)

## POST /api/conversations

* Description: Create new conversation (case) or edit existing
* Auth: Tenant session or API token
* Body:

```json
{
  "customer_phone": "+923001234567",
  "check_existing": true
}
```

* Logic:

  * If `check_existing=true` and open conversation exists → respond:

  ```json
  {
    "message": "Existing case found #123. Edit or create new?",
    "existing_case_id": 123
  }
  ```

  * If new, create conversation in `conversations` table, return conversation_id
* Response:

```json
{
  "conversation_id": 124,
  "status": "open"
}
```