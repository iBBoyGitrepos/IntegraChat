# 001-integrachat/scope.md

## In Scope (Phase 1)

### 1. User Management

* Public registration
* Login system
* Role: Owner (initial)

### 2. WhatsApp Configuration

* Store Phone Number ID
* Store Access Token (encrypted)
* Store Webhook Verify Token
* Support multiple numbers per account (2–3+)

### 3. Chat Management

* Receive messages via webhook
* Map messages to correct tenant
* Show chat inbox per phone number
* Manual reply capability
* AI reply assist

### 4. Structured Customer Data (Dynamic Schema)

#### 4.1 Custom Field Builder

Each tenant can create their own structured schema.
System does NOT enforce fixed fields.

Users can:

* Add field
* Edit field
* Delete field
* Change field status (active/inactive)
* Reorder fields

#### 4.2 Field Configuration

Each field contains:

* Label (visible name)
* System Key
* Data Type:

  * string
  * text
  * number
  * boolean
  * date
  * enum (dropdown)
* Max length / size
* Required flag
* Validation rules
* AI mapping instruction

#### 4.3 AI Mapping Engine

AI agent will:

* Guide customer to provide required data
* Validate format
* Extract values from conversation
* Map extracted values to tenant-defined fields
* Store both:

  * Original message
  * Structured mapped data

AI NEVER alters original user message.
Structured values are stored separately.

#### 4.4 Data Storage

* Dynamic field definitions stored per tenant
* Customer responses stored in flexible schema (JSON + indexed columns)
* Display in sortable/filterable data tables
* Export capability (future phase)

### 5. AI Agent

* Language auto detection (Urdu default)
* Hybrid tone (formal start, adaptive friendly)
* Guidance messages
* Format validation
* Classification
* FAQ auto-reply

### 6. Case Handling Logic

If existing open case:
→ Ask user: "You already have Case #ID. Edit old or create new?"