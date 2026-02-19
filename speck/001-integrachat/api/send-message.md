# 3. Send Message (send-message.md)

## POST /api/messages/send

* Description: Send message to customer via Meta WhatsApp
* Auth: Tenant session
* Body:

```json
{
  "conversation_id": 124,
  "message_type": "text",   // text | image | audio
  "message": "Hello, your request is received",
  "media_url": null
}
```

* Backend Logic:

  * Fetch tenant WhatsApp credentials
  * Call Meta WhatsApp Send API
  * Store outgoing message in `messages` table
* Response:

```json
{
  "message_id": 567,
  "status": "sent"
}
```