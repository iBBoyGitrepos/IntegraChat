## Project Name

IntegraChat — Multi‑Tenant WhatsApp Integration & AI Conversation Platform

## Product Type

Public SaaS (Multi‑Tenant)

## Core Idea

IntegraChat allows businesses, organizations, and service providers to:

* Create an account
* Connect their Meta WhatsApp Cloud API
* Manage customer conversations
* Use AI agent assistance
* Convert chats into structured customer records
* Design their own custom data structure (dynamic fields)
* View customer requirements in configurable data tables

This system is NOT limited to predefined schemas.
Each tenant can define their own structured customer data model.

---

## Dynamic Structured Data Engine

After connecting Meta WhatsApp, each user (tenant) can:

* Create custom fields
* Edit existing fields
* Delete fields
* Enable / Disable (status control)
* Define field properties

Field properties include:

* Field Name
* Field Slug (system key)
* Data Type (string, text, number, boolean, date, enum, etc.)
* Max Length / Capacity
* Required (yes/no)
* Default Value
* Validation Rules (regex / numeric range)
* AI Assist Enabled (yes/no)

AI Agent will collect and map incoming customer data according to the tenant-defined schema.

All sensitive credentials are encrypted and stored per tenant.

---

## Core Principles

1. Multi-Tenant Isolation (strict separation of user data)
2. AI does not modify original customer input
3. Structured data extraction layer
4. Manual + AI hybrid chat management
5. Scalable architecture for SaaS growth