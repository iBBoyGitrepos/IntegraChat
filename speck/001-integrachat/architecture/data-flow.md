# 3. Data Flow

## A. Tenant Registration Flow

1. User registers with username + password
2. Account created
3. User optionally configures WhatsApp
4. Tenant record created

---

## B. WhatsApp Message Flow

1. Customer sends message to tenant WhatsApp number
2. Meta sends webhook to IntegraChat
3. Webhook validates signature
4. System identifies tenant via phone_number_id
5. Message stored in `messages`
6. Conversation created or updated
7. AI mapping triggered (if enabled)
8. Structured data stored in JSON field
9. Optional AI reply generated

---

## C. Structured Data Mapping Flow

1. Tenant defines custom fields
2. AI receives schema + conversation context
3. AI extracts structured values
4. System validates against field rules
5. Store values in `customer_structured_data`
6. Dashboard displays formatted record

---

## D. Manual Reply Flow

1. Tenant sends message from dashboard
2. System decrypts access token
3. Calls WhatsApp send API
4. Message stored as outgoing
