# 1. Conversation Flow (flow.md)

## Overview

A conversation represents a chat thread between a customer and a tenant.
It is linked to the tenant, customer, and WhatsApp configuration.

### Flow Steps:

1. Customer sends a message via WhatsApp.
2. Webhook receives the message and validates tenant.
3. System identifies the customer:

   * Existing customer → attach to existing conversation
   * New customer → create record
4. Conversation record:

   * New → create conversation_id
   * Existing → update last_message_at, status open
5. AI Agent mapping (if enabled):

   * Extract structured data
   * Apply validation rules
6. Optional auto-reply sent
7. Messages stored in `messages` table

### Status Transitions:

* **open** → new messages arrive, active conversation
* **waiting_customer** → tenant responded, awaiting customer
* **waiting_tenant** → customer sent message, tenant has not yet responded
* **ai_processing** → AI extracting or validating structured data
* **resolved** → tenant closes conversation
* **archived** → historical storage
