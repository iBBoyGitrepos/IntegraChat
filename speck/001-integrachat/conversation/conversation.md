# Conversations — IntegraChat

This document defines the conversation management system for IntegraChat.

All conversation endpoints, flow, validation, and fallback strategies are included.

## 4. Notes & Additions

* All conversation queries must include `tenant_id` for isolation
* Conversations are linked to `customer_structured_data` for AI mapping
* Fallback messages do not overwrite original customer messages
* AI agent may provide suggestions, but tenant always has control
* Future enhancements: multi-threaded conversations, file attachments, voice note mapping