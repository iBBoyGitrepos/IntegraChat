# 4. Webhook / Incoming Messages (webhook.md)

## POST /api/webhook

* Description: Handle Meta WhatsApp webhook events
* Auth: Verify X-Hub-Signature-256 & Verify Token
* Body (example for text):

```json
{
  "phone_number_id": "1055934350926832",
  "from": "+923001234567",
  "type": "text",
  "text": "I have a question about product X"
}
```

* Backend Logic:

  1. Validate signature & verify token
  2. Identify tenant via phone_number_id
  3. Find or create customer
  4. Find or create conversation
  5. Store message in `messages`
  6. Trigger AI mapping engine (if enabled)
  7. Optional auto-reply

* Response:

```json
{
  "status": "received"
}
```