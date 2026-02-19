=================== PROMT 1 ===========================================================
Hi! GPT 🤖
Main requirements:
I need to build & integrate the software component "WhatsApp integration with system/application & AI chatbot" for-> "Yasalunak - Fatwa Management System".
SRS:
📊 Workflow
User → WhatsApp
 ⬇
 Bot collects structured data
 ⬇
 System creates Fatwa Case  
 ⬇
 "WhatsApp qustion listing" Fatwa
 ⬇
 Initiator verifies & categorizes
 ⬇
 Assign to Mufti
 ⬇
 Mufti drafts Fatwa
 ⬇
 Approved
 ⬇
 Reply sent via WhatsApp

User story:
For there Darulifta 2-3 phone numbers which for the 'Sail' asking the questions with personal details & his qustion to the Darulifta and than the Darulifta Initiator role user the initialized the (question & sail info & religious tech classifications etc) for the new questions listing to preform the Fatwa complete procedure. 

IntegraChat - Meta for Developers ??/:
There is my masup old chat & discussion with GPT (for some your understanding): 
App ID: CHANGE_WITH_APP_ID
App Secret: CHANGE_WITH_APP_SECRET   (Keep this private!)
Display Name: IntegraChat
Namespace: (leave blank)
App Domains: whats-app-bot--ibboyforever.replit.app
Contact Email: ibboyforever@gmail.com
Privacy Policy URL: https://whats-app-bot--ibboyforever.replit.app/privacy-policy
Terms of Service URL: https://whats-app-bot--ibboyforever.replit.app/terms-of-service
User Data Deletion URL: https://whats-app-bot--ibboyforever.replit.app/delete-data
App Icon: 1024 x 1024 image
Category: Messenger Bots for Business

Notes: We do project with Speck Driven Development SDD for both create system (Copilot + Codex) we need to create speck directory;

Development invoirnment:
1 VS code
2 Copilot & Codex
3 Github
4 Render for hosting 

Tech stack:
Php+MySQL+(if needed js)+APIs+KEY+phon etc bla bla;
We use the GPT-Neo huggingface for AI chatbot (if best ✔);
We use https://developers.facebook.com/

I have plaining:
to create first sepret 'IntegraChat' app "WhatsApp integration with system/application & AI chatbot" independend, Than we go next.

Now you discrib/plaining/full-details the full projuct.


=================== PROMT 2 ===========================================================
1️⃣ WhatsApp Behavior -
1. Both auto detect (default is Urdu, else slam, Dowa etc are in arabic)
2. User be able to edit answers before submit ✔ in last the AI was show all details for confirm.
3. Use standard timing, Spouse user input after many time the chat was still continue again. 
4. Allow voice notes
5. Allow images

2️⃣ Darulifta Workflow -
1. when bot collect the info than ask to sail this is your 1st question, than 03 question with reconfirm the same personal info...
2. Yes 
3. Yes

3️⃣ AI Agent Personality -
Hybrid (suggest tone) (default start with Mufti toon)

4️⃣ Technical Decisions -
1. PHP Version 7.4.33
2. pure PHP
3. MySQL / MariaDB: 10.4.27 (MariaDB)
4. https://onagraceous-norbert-luggageless.ngrok-free.dev/
5. also Use exactly-> $conn = mysqli_connect("", "", "", ""); not use PDO

5️⃣ Security -
1 yes
2 use standerd. also not more strickted.

{
  "name": "exact user words",
  "Email": "exact user email@",
  "gender": "exact user words",
  "age": "18",
  "Country": "Karachi Pakistan",
  "maslak": "Hanafi", 
  "user_notes": "Else user won't to ask"
  "ai_notes": "AI was asking about user to initiator/admin"
  "question_original": "exact text",
  "question_ai_clean": "...",
  "ai_category": "talaq"
}

WhatsApp_Meta_Integration.md-> "
# WhatsApp Business + Meta App Integration

## 1. Meta App Details

```text
App Name / Display Name: IntegraChat
App ID: CHANGE_WITH_APP_ID
App Secret (Sensitive – keep private!): CHANGE_WITH_APP_SECRET
Namespace: (leave blank)
App Domains: https://onagraceous-norbert-luggageless.ngrok-free.dev/
Contact Email: ibboyforever@gmail.com
Privacy Policy URL: https://onagraceous-norbert-luggageless.ngrok-free.dev/privacy-policy
Terms of Service URL: https://onagraceous-norbert-luggageless.ngrok-free.dev/terms-of-service
User Data Deletion URL: https://onagraceous-norbert-luggageless.ngrok-free.dev/delete-data
App Icon: 1024 x 1024 image
Category: Messenger Bots for Business
```

## 2. WhatsApp Business Setup
```text
Test Phone Number: +1 555 156 2688
Phone Number ID: CHANGE_WITH_PHONE_NUMBER_ID
WhatsApp Business Account ID: 1447039350542284
Permanent Access Token (Sensitive – use only in backend): CHANGE_WITH_PERMANENT_ACCESS_TOKEN
```

## 3. Webhook Configuration
```text
Webhook URL / Callback URL: https://onagraceous-norbert-luggageless.ngrok-free.dev/webhook.php
Verify Token: CHANGE_WITH_VERIFY_TOKEN
Methods: GET (for verification), POST (for messages)
```
" 
GPT-Neo-Token.md-> "
# GPT-Neo Hugging Face Token

## Token Details

```text
Name: GPT-Neo-Chatbot-Token
Access Token: CHANGE_WITH_ACCESS_TOKEN
Permissions: Fine-grained
```

## Permissions for Chatbot

- ✅ Make calls to Inference Providers  
- ✅ Make calls to your Inference Endpoints  

## Do NOT check (why)

- ❌ Manage your Inference Endpoints → Only needed to create/update/delete models (not required for chatbot).  
- ❌ Repositories → Access or edit code/models in your Hugging Face repos.  
- ❌ Webhooks → Manage notifications from Hugging Face.  
- ❌ Billing → View payment info or usage.  
- ❌ Jobs → Start/manage training or inference jobs.  

> Only the first two Inference permissions are checked for a GPT-Neo chatbot. Keep token private and secure.
"


What You Do:
Make speck .md files
make the .env file 
And more you won't etc

=================== PROMT 3 ===========================================================
You GPT listen->
Now we making the integrachat, which is the platform/SaaS where users make his account first than he connect with his Meta Whatsap infos (Token, id etc) now he can manage his costumers chats with (manually ask & AI Agent) and manage costumers requirements/info in formatted form (Data tables & DB structured) not just FMS details. 
1. Many user can axis publicaly.
2. Make acount.
3. Configure the Meta WhatsApp details.
4. System handles the all users (Meta info etc, customers demands in db)
5. show users to the all chats with customers per his meta config spouse 2-3 numbers.
6. Users can see his customers info & requirements in structural form via data table.

For this IntegraChate, forget the FMS.

👉YES  (B) Ask “You already have case #123 — edit old or create new?”

What you do:
write -> 000-overview.md, 001-integrachat/vision.md, 001-integrachat/scope.md 001-integrachat/non-goals.md, glossary.md; after these hight level we go on the low level .mds. 
rewrite .env If you wont, because the all users sensitive configurations store in db via string or encrypted.
Do - Else if you won't

=================== GPT REPLY ➡ PROMT 3 ===========================================================
# 000-overview.md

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

====================================================================

# 001-integrachat/vision.md

## Vision Statement

To become a modular WhatsApp automation infrastructure that transforms raw chat conversations into structured, manageable business intelligence.

## Long-Term Vision

* Public SaaS
* Multi-industry usage
* AI-powered structured intake engine
* Plugin-based domain logic (FMS later as module)

## Strategic Direction

Phase 1: Core SaaS with WhatsApp + Structured Data
Phase 2: AI Optimization & Automation
Phase 3: Marketplace / Domain Modules (e.g., FMS, CRM, Support Desk)

====================================================================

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

====================================================================

# 001-integrachat/non-goals.md

## Not Included in Phase 1

* Full CRM automation workflows
* Billing system
* Subscription plans
* Marketplace integrations
* Advanced analytics dashboards
* Team roles (multi-admin)
* On-premise deployment

## Explicitly Excluded

* Editing original user message text
* Managing Meta App creation for users
* Direct access to user Meta dashboard

====================================================================

# 001-integrachat/glossary.md

## Tenant

A registered SaaS user who connects their own WhatsApp Business configuration.

## Customer

End-user sending WhatsApp messages to tenant's number.

## Structured Record

A tenant-defined formatted dataset extracted from conversation and stored according to the custom schema created by the tenant.

It includes:

* Original raw message
* AI-mapped structured values
* Field-wise validation status

## AI Cleaned Question

Rewritten version of original message for classification/search (stored separately).

## Hybrid Tone

AI begins formally and adapts based on conversation style.

====================================================================

# Updated .env (SaaS Version)

APP_NAME=IntegraChat
APP_ENV=development
APP_DEBUG=true
APP_URL=[http://localhost](http://localhost)

DB_HOST=localhost
DB_USER=root
DB_PASS=
DB_NAME=integrachat_saas

# Master Encryption Key (for encrypting tenant tokens)

MASTER_ENCRYPTION_KEY=CHANGE_THIS_STRONG_KEY

# Global AI Config

AI_PROVIDER=huggingface
AI_MODEL=gpt-neo
AI_TOKEN=CHANGE_ME

# Webhook Base URL

WEBHOOK_BASE_URL=[https://yourdomain.com/webhook.php](https://yourdomain.com/webhook.php)

# Default System Settings

SESSION_TIMEOUT_MIN=60
RATE_LIMIT_PER_MIN=20

====================================================================

## Important Note

Tenant-specific sensitive data (Access Tokens, Phone Number IDs)
MUST NOT be stored in .env.
They must be:

* Stored in database
* Encrypted using MASTER_ENCRYPTION_KEY
* Decrypted only during API calls

====================================================================

# 001-integrachat/config.md

## Configuration Strategy

IntegraChat uses a layered configuration model:

1. System-Level Configuration (.env)
2. Tenant-Level Configuration (database, encrypted)
3. Runtime Configuration (resolved per request)

---

## 1. System-Level (.env)

Used for:

* Database connection
* Master encryption key
* Global AI defaults
* Rate limiting defaults
* Application environment

System-level config MUST NOT contain tenant WhatsApp credentials.

---

## 2. Tenant-Level Configuration (Database)

Stored per tenant:

* WhatsApp Phone Number ID
* WhatsApp Access Token (encrypted)
* Webhook Verify Token
* Business Display Name
* AI behavior preferences
* Custom field schema definitions

Encryption flow:

* Encrypt before insert
* Decrypt only during API call
* Never log decrypted tokens

---

## 3. AI Configuration Model

Global defaults:

* Model: gpt-neo
* Tone: hybrid
* Default language: Urdu

Tenant override (future phase):

* Tone preference
* Auto-reply enable/disable
* AI strict validation mode

====================================================================

# 001-integrachat/security.md

## Security Architecture Overview

Security layers:

1. Application Security
2. Tenant Isolation
3. Webhook Validation
4. Data Protection
5. Abuse Prevention

---

## 1. Application Security

### Account Creation Model

User registration is simple:

* Username
* Password

After registration:

* User immediately gets access to dashboard.
* WhatsApp configuration is optional during signup.
* If skipped, user can configure later inside dashboard settings.

Configuration wizard (optional step during registration):

* WhatsApp Phone Number ID
* Access Token
* Verify Token

System must allow skipping configuration without blocking account creation.

---

### Authentication & Session Security

* Password hashing (bcrypt)
* Session regeneration after login
* CSRF protection (form tokens)
* Input validation & sanitization
* Login rate limiting
* Secure session cookies (HttpOnly, Secure in production)

---

## 2. Tenant Isolation

Every table containing customer data MUST include:

* tenant_id (indexed)

All queries must filter by tenant_id.
No cross-tenant joins without explicit control.

---

## 3. WhatsApp Webhook Security

* Verify Token validation (GET)
* Validate X-Hub-Signature-256 header
* Reject unknown phone_number_id
* Rate limit incoming requests

---

## 4. Encryption Strategy

Sensitive fields encrypted using:

* AES-256-CBC
* MASTER_ENCRYPTION_KEY

Encrypted fields:

* WhatsApp Access Token
* Future API keys

---

## 5. Abuse & Spam Protection

* Rate limit per customer phone
* Basic bot detection rules
* Configurable message threshold
* Optional OTP verification (future enhancement)

---

## 6. Logging Rules

Allowed to log:

* Message IDs
* Phone numbers (masked)
* Timestamps

Never log:

* Access tokens
* Decrypted secrets
* Raw passwords

====================================================================

# 001-integrachat/deployment.md

## Deployment Architecture (Phase 1)

Stack:

* PHP 7.4.33 (pure PHP)
* MariaDB 10.4.x or MySQL 5.7+/8.x
* mysqli extension (NOT PDO)
* Database connection must use:
  $conn = mysqli_connect("host", "user", "pass", "db");
* Nginx or Apache
* HTTPS required

---

## Environment Types

1. Local Development

   * ngrok for webhook testing
   * Debug enabled

2. Staging

   * HTTPS domain
   * Real webhook endpoint
   * Debug disabled

3. Production

   * HTTPS enforced
   * Firewall rules
   * Database backups enabled

---

## Deployment Checklist

Before going live:

* Rotate all test tokens
* Set APP_ENV=production
* Set APP_DEBUG=false
* Configure strong MASTER_ENCRYPTION_KEY
* Enable HTTPS certificate
* Verify webhook signature validation
* Enable database daily backup

---

## Scaling Strategy (Future)

Phase 1: Single server
Phase 2: Separate DB server
Phase 3: Queue system for AI processing
Phase 4: Horizontal scaling with load balancer

---

## Backup Policy

* Daily database backup
* 7-day rolling retention
* Secure storage location

====================================================================

# 001-integrachat/database/schema.md

## Database Architecture Strategy

Model: Hybrid (Indexed Core Columns + JSON Flexible Storage)

Goals:

* Strong multi-tenant isolation
* Flexible dynamic fields
* Good query performance
* Scalable for SaaS growth

---

## 1. Core Tables

### tenants

* id (PK)
* username (unique)
* password_hash
* status (active/suspended)
* created_at
* updated_at

---

### whatsapp_configs

* id (PK)
* tenant_id (FK, indexed)
* phone_number_id (indexed)
* access_token_encrypted (text)
* verify_token
* display_name
* status
* created_at

One tenant can have multiple WhatsApp numbers.

---

### customers

* id (PK)
* tenant_id (indexed)
* whatsapp_config_id (indexed)
* phone_number (indexed)
* name (nullable, indexed)
* email (nullable, indexed)
* status (active/blocked)
* created_at
* updated_at

Indexed core fields are stored separately for filtering & performance.

---

### conversations

* id (PK)
* tenant_id (indexed)
* customer_id (indexed)
* whatsapp_config_id (indexed)
* status (open/closed/pending)
* last_message_at
* created_at

---

### messages

* id (PK)
* tenant_id (indexed)
* conversation_id (indexed)
* direction (incoming/outgoing)
* message_type (text/image/audio)
* message_text (longtext)
* media_url (nullable)
* raw_payload (json)
* created_at

---

## 2. Dynamic Schema Tables

### custom_fields

* id (PK)
* tenant_id (indexed)
* label
* field_key (unique per tenant)
* data_type (string/text/number/boolean/date/enum)
* max_length (nullable)
* required (boolean)
* validation_rules (json)
* ai_instruction (text)
* status (active/inactive)
* sort_order
* created_at

---

### customer_structured_data

Hybrid model:

* id (PK)
* tenant_id (indexed)
* customer_id (indexed)
* conversation_id (indexed)
* core_data_json (json)
* ai_meta_json (json)
* created_at
* updated_at

Explanation:

* core_data_json → key/value map of custom fields
* ai_meta_json → classification, confidence score, processing notes

---

## 3. Performance Indexing Strategy

Indexes required:

* tenant_id on all tenant-owned tables
* phone_number on customers
* field_key + tenant_id on custom_fields
* conversation_id on messages
* status on conversations

---

## 4. Data Isolation Rule

Every query MUST include:
WHERE tenant_id = ?

No global queries allowed.

====================================================================

# 001-integrachat/database/migrations.md

## Migration Strategy

All migrations must be:

* Versioned
* Incremental
* Reversible (where possible)

Naming Convention:
YYYYMMDD_HHMM_description.sql

Example:
20260218_1200_create_tenants_table.sql

---

## Migration Order (Phase 1)

1. create_tenants_table
2. create_whatsapp_configs_table
3. create_customers_table
4. create_conversations_table
5. create_messages_table
6. create_custom_fields_table
7. create_customer_structured_data_table

---

## Example Migration Snippet

CREATE TABLE tenants (
id INT AUTO_INCREMENT PRIMARY KEY,
username VARCHAR(100) UNIQUE NOT NULL,
password_hash VARCHAR(255) NOT NULL,
status VARCHAR(20) DEFAULT 'active',
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
updated_at TIMESTAMP NULL
);

---

## JSON Field Support

MariaDB 10.4 / MySQL 5.7+ supports JSON.
If JSON type unavailable:

* Use LONGTEXT
* Validate JSON before insert

---

## Future Migrations (Planned)

* subscription system
* role management
* analytics tables
* audit logs

---

## Migration Execution Rule

Use mysqli:

$conn = mysqli_connect("host", "user", "pass", "db");

Run migrations sequentially.
Log execution status in migration_history table.

====================================================================




=================== PROMT 4 ===========================================================
Thanks! Please create & add these files in below the 'Integrachat-initial-specs' file-> config.md, security.md, deployment.md
For all time: If you won't any time you can ask me some any think.

=================== PROMT 5 ===========================================================
V Thank U; The all most is right ✅

Just modify and do some thinks ->
In security.md keep about - User make SaaS account by simply 
Username, Passwords Than he have account; after that, litter he can complete configuration in his dashboard. 
But in the acount creation procedure where we asking users to configurator full, if user won't skip it can later.

In deployment.md under 'Deployment Architecture (Phase 1)'-> 
MariaDB 10.4.x in this add MySQL; use $conn = mysqli_connect() exact use this $conn variable and mysqli_connect() not PTO;

=================== PROMT 6 ===========================================================
It's time to Database schema design (multi-tenant + dynamic fields architecture).
We do hybrid (JSON + indexed core fields), but most fields are the independent for good flexible.

speck\001-integrachat\database\schema.md 
&
speck\001-integrachat\database\migrations.md

=================== PROMT 7 ===========================================================
Massa Allah!
Next we move on-> 
ai, api, architecture, conversation folders for .mds ??
v short ans.

=================== PROMT 8 ===========================================================
So starting these 'architecture'->(containers.md, data-flow.md, states.md, system-context.md)
Write all in architecture.md file for IntegraChat 😃.

=================== GPT REPLY ➡ PROMT 8 ===========================================================
# Architecture

This document defines the complete high-level system architecture for the IntegraChat SaaS Platform.

IntegraChat is a multi-tenant WhatsApp + AI structured data platform.

---

# Final Architecture Structure

The architecture section consolidates:

1. System Context
2. Containers Architecture
3. Data Flow
4. State Model

All sections are defined below in this single `architecture.md` file.

====================================================================

# 1. System Context

## Purpose

Defines how IntegraChat interacts with external actors and systems.

## Primary Actors

* SaaS Tenant (Business Owner)
* Tenant Staff (future phase)
* Customer (WhatsApp end-user)
* AI Service Provider (LLM)
* System Administrator (Platform owner)

## External Systems

* Meta WhatsApp Cloud API
* AI Provider API (HuggingFace / LLM)
* Email Service (optional)
* Database Server (MySQL / MariaDB)
* Cloud Hosting Provider

## System Boundary

IntegraChat is a multi-tenant SaaS platform.

Each tenant:

* Has isolated data
* Connects their own WhatsApp credentials
* Defines their own structured data schema

Platform owner cannot mix tenant data.

====================================================================

# 2. Containers Architecture

Defines major logical system components.

---

## 1. Web Application (Tenant Dashboard)

Technology: PHP (Server-rendered UI)

Responsibilities:

* Registration & login
* WhatsApp configuration
* Custom field builder
* Chat inbox view
* Structured data tables
* AI configuration controls

---

## 2. Backend Core (Application Layer)

Technology: Pure PHP 7.4 + mysqli

Responsibilities:

* Authentication & session management
* Tenant isolation enforcement
* Webhook routing
* Conversation management
* Message persistence
* Structured data mapping
* Encryption / decryption of credentials

This layer is stateless except for session.

---

## 3. Webhook Handler Layer

Responsibilities:

* Receive Meta webhook events
* Validate signature
* Detect correct tenant via phone_number_id
* Store incoming messages
* Trigger AI mapping if enabled

---

## 4. AI Processing Layer

Responsibilities:

* Language detection
* Structured field extraction
* Field validation guidance
* AI classification metadata
* Hybrid tone response generation

AI never modifies original customer message.

---

## 5. Database Layer

Technology: MariaDB 10.4.x or MySQL 5.7+/8.x
Connection method:

$conn = mysqli_connect("host", "user", "pass", "db");

Responsibilities:

* Tenant storage
* WhatsApp configurations
* Customers
* Conversations
* Messages
* Dynamic field definitions
* Structured data JSON storage
* AI metadata storage

---

## 6. Optional Realtime Layer (Future)

* WebSocket server or polling
* Live inbox updates
* Notification system

====================================================================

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

====================================================================

# 4. State Model

## Conversation States

* open
* waiting_customer
* waiting_tenant
* ai_processing
* resolved
* archived

---

## Customer Status

* active
* blocked
* flagged

---

## Custom Field Status

* active
* inactive

---

## WhatsApp Configuration Status

* active
* expired_token
* disabled

====================================================================

# Architectural Principles

* Multi-tenant first design
* Strict tenant isolation (tenant_id required in all queries)
* Hybrid schema (Indexed core + JSON flexible data)
* AI assistive, not authoritative
* Encryption for sensitive credentials
* Stateless API pattern
* Horizontal scaling ready
* Security-first webhook validation

====================================================================

=================== PROMT 9 ===========================================================
Thanks! man for calling me heroiBByt 😎
It's time to build 'api'->(callbacks.md, create-case.md, send-message.md, webhook.md)  
Note: If you won't a add/remove in api md for resonable. if you won't you can. 
Write all in api.md file for IntegraChat 😃.

=================== GPT REPLY ➡ PROMT 9 ===========================================================
# API Reference — IntegraChat

This document defines all REST/HTTP endpoints for the IntegraChat SaaS Platform.

All APIs follow:

* JSON request/response format
* HTTPS only
* Tenant authentication via session or API token
* Rate limiting per tenant

====================================================================

# 1. Callbacks / Health Check (callbacks.md)

## GET /api/health

* Description: Check system status
* Auth: None
* Response:

```json
{
  "status": "ok",
  "timestamp": "2026-02-18T00:00:00Z"
}
```

## GET /api/tenant-info

* Description: Fetch basic tenant info
* Auth: Tenant session
* Response:

```json
{
  "tenant_id": 123,
  "username": "example",
  "whatsapp_numbers": ["+920000000000", "+920000000001"]
}
```

====================================================================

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

====================================================================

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

====================================================================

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

====================================================================

# 5. Notes & Additions

* Optional endpoints can be added for:

  * Listing conversations `/api/conversations/list`
  * Fetching messages `/api/messages/list`
  * Managing dynamic fields `/api/custom-fields`
  * AI meta info `/api/ai/meta`
* All endpoints must enforce tenant_id isolation
* All input validated & sanitized

====================================================================

=================== PROMT 10 ===========================================================
Now create the 'conversation'->(fallback.md, flow.md, validation.md)  
Note: If you won't a add/remove in conversation md for resonable. if you won't you can. 
Write all in conversation.md file for IntegraChat 😃.

=================== GPT REPLY ➡ PROMT 10 ===========================================================
# Conversations — IntegraChat

This document defines the conversation management system for IntegraChat.

All conversation endpoints, flow, validation, and fallback strategies are included.

====================================================================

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

====================================================================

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

====================================================================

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

====================================================================

# 4. Notes & Additions

* All conversation queries must include `tenant_id` for isolation
* Conversations are linked to `customer_structured_data` for AI mapping
* Fallback messages do not overwrite original customer messages
* AI agent may provide suggestions, but tenant always has control
* Future enhancements: multi-threaded conversations, file attachments, voice note mapping

====================================================================

=================== PROMT 11 ===========================================================
I like you style to create .mds 😊 countinue it.
Now create the 'ai'->(prompts.md, responsibilities.md, safety.md)  
Note: If you won't a add/remove in ai md for resonable. if you won't you can. 
Write all in ai.md file for IntegraChat 😃.

=================== PROMT 12 ===========================================================
Waooo!
In there you have mansions about - 
Tenants can make Massage templets (name, massage content, apply-when (for ai), status, etc...). The ai was reding the temps which one when use by using red temp->use_case text.
DB table stature.
AI was reading the old chats to starting the new massage/replay.

Modify ☝ in this-> 'AI Architecture — IntegraChat'

=================== GPT REPLY ➡ PROMT 12 ===========================================================
# AI Architecture — IntegraChat

This document defines how Artificial Intelligence operates inside IntegraChat.

AI in IntegraChat is:

* Assistive (not authoritative)
* Schema-driven
* Tenant-controlled
* Template-aware
* Context-aware
* Safety-governed

====================================================================

# 1. AI Responsibilities (responsibilities.md)

## Core Responsibilities

1. Structured Data Extraction

   * Extract values from customer messages
   * Map to tenant-defined custom fields
   * Respect validation rules

2. Intent & Use-Case Detection

   * Detect customer intent
   * Match to configured template `apply_when` rules

3. Context-Aware Reply Generation

   * Read recent conversation history
   * Understand conversation state
   * Generate structured reply suggestion

4. Template Selection & Injection

   * Select correct message template
   * Inject dynamic variables
   * Follow tenant tone & branding

5. Missing Data Guidance

   * Identify incomplete required fields
   * Ask structured clarification questions

## Explicit Non-Responsibilities

AI must NOT:

* Modify stored original messages
* Change database records directly
* Override tenant configuration
* Access other tenants’ data
* Execute business logic

All outputs are suggestions stored in `ai_meta_json`.

====================================================================

# 2. Message Template Engine 

Tenants can create message templates used by AI.

## Template Purpose

Templates allow:

* Standardized replies
* Case confirmations
* Missing field reminders
* Welcome messages
* Resolution messages

AI reads templates and decides which one to use based on `apply_when` logic.

## Template Fields

* name
* message_content
* apply_when (use_case condition text)
* status (active / inactive)
* tone_override (optional)
* priority (optional)

## Example apply_when

* "missing_required_fields"
* "new_case_created"
* "case_resolved"
* "intent:consultation"
* "fallback_after_retry"

AI evaluates:

1. Current conversation state
2. Validation result
3. Intent detection
4. Retry count

Then selects highest-priority active template.

## Dynamic Variables

Templates support placeholders:

{{customer_name}}
{{case_id}}
{{missing_fields}}
{{tenant_name}}

AI injects validated structured data before sending.

====================================================================

# 3. Template Database Structure

Table: message_templates

* id (uuid)
* tenant_id (uuid)
* name (varchar 150)
* message_content (text)
* apply_when (varchar 255)
* priority (int default 0)
* tone_override (varchar 50 nullable)
* status (enum: active/inactive)
* created_at
* updated_at

Indexes:

* (tenant_id)
* (tenant_id, status)
* (tenant_id, apply_when)

Isolation rule:
All queries filtered by tenant_id.

====================================================================

# 4. Context Memory & Chat History Reading

AI reads previous conversation messages before generating reply.

## Context Strategy

1. Retrieve last N messages (configurable, default 10)
2. Include:

   * role (customer / tenant / ai)
   * timestamp
   * structured data state
3. Include:

   * conversation status
   * retry_count

## Context Rules

* Old messages are read-only
* System instructions cannot be overridden by user messages
* Suspicious instructions removed
* Long histories truncated safely

## New Reply Generation Flow

1. Load conversation history
2. Load structured data
3. Run validation
4. Detect use-case
5. Match template
6. Inject variables
7. Generate final suggestion
8. Return JSON output

====================================================================

# 5. Prompt Design (prompts.md)

## Structured Extraction Prompt

System:
"You are a structured data extraction assistant. Extract only valid values based on provided schema. Return JSON only."

Includes:

* Tenant schema
* Conversation history
* Validation rules

## Template-Based Reply Prompt

System:
"You are an assistant generating replies using provided template. Do not invent data. Use placeholders only if data exists."

Includes:

* Selected template
* Injected variables
* Conversation context
* Tone configuration

Return JSON only:

{
"reply": "...",
"confidence": 0.92,
"used_template": "welcome_case"
}

====================================================================

# 6. Safety & Governance (safety.md)

## 1. Tenant Isolation

* Every AI request includes tenant_id
* Templates scoped per tenant
* No cross-tenant memory

## 2. Prompt Injection Protection

Before AI call:

* Remove override attempts
* Ignore "ignore previous instructions"
* Strip suspicious system-like patterns

## 3. Output Validation

After AI response:

* Validate JSON format
* Enforce schema rules
* Enforce max length
* Reject hallucinated placeholders

## 4. Retry & Fallback

If AI fails:

* Retry once
* If still invalid → use fallback template
* Mark conversation waiting_tenant

## 5. Audit Logging

Store:

* Model name
* Prompt hash
* Response hash
* Token usage
* Template used
* Timestamp

No raw API keys stored.

## 6. Human Override

Tenant can:

* Edit reply before sending
* Disable AI per conversation
* Disable templates per conversation
* Disable AI globally

====================================================================

# AI Architectural Principles

* AI assists structured workflows
* Templates control messaging consistency
* Deterministic JSON output required
* Context-aware but secure
* Validation layer always enforced
* Human-in-the-loop supported
* Secure by design

====================================================================

=================== PROMT 13 ===========================================================
Amazing bro now make final speck for the UI, layouts, mockups, UX, screens.
As you knw our speck directory add folder for this ☝ purpose under 'speck' or 001-integrachat and make some relative .md file.

Some my demands for UI design them: Making the modern, tech style, clean, green base color, using light colors for other thinks, light & dark them, hovers effects, glowing light effects, blure & mirror effects/surface, cool vibes, follow like big brands style discord, WhatsApp, Email etc.

After that ☝ create the one .md file with folder name where write all .md file contents.

=================== PROMT 14 ===========================================================
SaaS Pages
Pages (home page (landing), about page, login, startup configurations, Overview->[dashboard], chats/inbox->[status... draft, favorite etc], customers structure data ->[requirements/arguments, personal info], custom fields data, AI customization->[personality, rules , boundries, message templets], Meta account configuration, Privacy policy, Terms of Service, User data deletion, subscriptions & plains, notifications, Settings)

notes: ☝ the home, about pages are show just if user not login; also the content pages are just create with basic needs & without too much detailed, letter we can enhanced.

Sidebar
links (Overview->[dashboard], chats/inbox->[status... draft, favorite etc], customers structure data ->[requirements/arguments, personal info], custom filds data, AI customization->[personality, rules , boundries message templets], Meta account configuration, Privacy policy, Terms of Service, User data deletion, subscriptions & plains, notifications, Settings)

Notes: ☝ there Overview, chats/inbox, AI customization etc are the headings & classification of exact pages.

Conversation List Panel
Filter tabs (All / Open / Waiting / drafts/ favorites / Trash etc)
Thumbnail (customer -> profile image, name, status, tags etc) 
each user profile color show multi nice random color. 

Chat View Panel
Files/doc/image upload btn [📎]
button for send massage
button for voice message

Chat Details Panel
panel open from right-side
center profile pic in circle
customer full name
etc details...

3. screens.md
Create account page
full page, half side cover bg image with some headings, titles, short para, cta btn

Login / Register
Headings
Error box with err icon (show if err)
Username or Email (input)
Password (input)
login btn.

startup configurations page
account setup procedures flow on top [about you]➡[Meta account setup]➡[Make data stature fields]➡[AI customization]➡[overview confirm]
after complete one step the next screen moves animated scroll smoothly.

Dashboard
cards [total customers, data entries, chats, etc]
graphs display data
last chat

Custom Data Fields 
Show like big form
...

Customers Structure Data
2 tabs (argumens/items, users)
Grid | list toggle btn
Data table 
Rows/intires: field via db [edit][delet][status]

Meta WhatsApp account configuration
some tabs (? etc...)
Show like Big form (big inputs)

AI customization->[personality, roles, instructions foundries, message templets]
tabs (personality, rules , boundries, message templets etc)
Show like Big form (big inputs)

Notifications, Settings <-Pages
I have no any idea now. 

Home, about <-Pages
Note for basic content creating heading, parah, cta [login][singup] 
note: after login these are not show.

Privacy policy, Terms of Service, User data deletion, subscriptions & plains <-Pages
For these make not for Copilot/Codex create basic content for these; the subscriptions & plains page have 3-4 long cards where pricing, bluets of precuts, services cta btn [subscribe now]

Notes: there I'm try to define some with many mistakes you keep it proper, sequence, naming etc.
Now you understand some more and modify and add corrections, improve and keep it spared .md file 'UI / UX Specification'.

=================== GPT REPLY ➡ PROMT 14 ===========================================================
# AI Architecture — IntegraChat

This document defines how Artificial Intelligence operates inside IntegraChat.

AI in IntegraChat is:

* Assistive (not authoritative)
* Schema-driven
* Tenant-controlled
* Template-aware
* Context-aware
* Safety-governed

====================================================================

# 1. AI Responsibilities (responsibilities.md)

## Core Responsibilities

1. Structured Data Extraction

   * Extract values from customer messages
   * Map to tenant-defined custom fields
   * Respect validation rules

2. Intent & Use-Case Detection

   * Detect customer intent
   * Match to configured template `apply_when` rules

3. Context-Aware Reply Generation

   * Read recent conversation history
   * Understand conversation state
   * Generate structured reply suggestion

4. Template Selection & Injection

   * Select correct message template
   * Inject dynamic variables
   * Follow tenant tone & branding

5. Missing Data Guidance

   * Identify incomplete required fields
   * Ask structured clarification questions

## Explicit Non-Responsibilities

AI must NOT:

* Modify stored original messages
* Change database records directly
* Override tenant configuration
* Access other tenants’ data
* Execute business logic

All outputs are suggestions stored in `ai_meta_json`.

====================================================================

# 2. Message Template Engine (NEW)

Tenants can create message templates used by AI.

## Template Purpose

Templates allow:

* Standardized replies
* Case confirmations
* Missing field reminders
* Welcome messages
* Resolution messages

AI reads templates and decides which one to use based on `apply_when` logic.

## Template Fields

* name
* message_content
* apply_when (use_case condition text)
* status (active / inactive)
* tone_override (optional)
* priority (optional)

## Example apply_when

* "missing_required_fields"
* "new_case_created"
* "case_resolved"
* "intent:consultation"
* "fallback_after_retry"

AI evaluates:

1. Current conversation state
2. Validation result
3. Intent detection
4. Retry count

Then selects highest-priority active template.

## Dynamic Variables

Templates support placeholders:

{{customer_name}}
{{case_id}}
{{missing_fields}}
{{tenant_name}}

AI injects validated structured data before sending.

====================================================================

# 3. Template Database Structure

Table: message_templates

* id (uuid)
* tenant_id (uuid)
* name (varchar 150)
* message_content (text)
* apply_when (varchar 255)
* priority (int default 0)
* tone_override (varchar 50 nullable)
* status (enum: active/inactive)
* created_at
* updated_at

Indexes:

* (tenant_id)
* (tenant_id, status)
* (tenant_id, apply_when)

Isolation rule:
All queries filtered by tenant_id.

====================================================================

# 4. Context Memory & Chat History Reading

AI reads previous conversation messages before generating reply.

## Context Strategy

1. Retrieve last N messages (configurable, default 10)
2. Include:

   * role (customer / tenant / ai)
   * timestamp
   * structured data state
3. Include:

   * conversation status
   * retry_count

## Context Rules

* Old messages are read-only
* System instructions cannot be overridden by user messages
* Suspicious instructions removed
* Long histories truncated safely

## New Reply Generation Flow

1. Load conversation history
2. Load structured data
3. Run validation
4. Detect use-case
5. Match template
6. Inject variables
7. Generate final suggestion
8. Return JSON output

====================================================================

# 5. Prompt Design (prompts.md)

## Structured Extraction Prompt

System:
"You are a structured data extraction assistant. Extract only valid values based on provided schema. Return JSON only."

Includes:

* Tenant schema
* Conversation history
* Validation rules

## Template-Based Reply Prompt

System:
"You are an assistant generating replies using provided template. Do not invent data. Use placeholders only if data exists."

Includes:

* Selected template
* Injected variables
* Conversation context
* Tone configuration

Return JSON only:

{
"reply": "...",
"confidence": 0.92,
"used_template": "welcome_case"
}

====================================================================

# 6. Safety & Governance (safety.md)

## 1. Tenant Isolation

* Every AI request includes tenant_id
* Templates scoped per tenant
* No cross-tenant memory

## 2. Prompt Injection Protection

Before AI call:

* Remove override attempts
* Ignore "ignore previous instructions"
* Strip suspicious system-like patterns

## 3. Output Validation

After AI response:

* Validate JSON format
* Enforce schema rules
* Enforce max length
* Reject hallucinated placeholders

## 4. Retry & Fallback

If AI fails:

* Retry once
* If still invalid → use fallback template
* Mark conversation waiting_tenant

## 5. Audit Logging

Store:

* Model name
* Prompt hash
* Response hash
* Token usage
* Template used
* Timestamp

No raw API keys stored.

## 6. Human Override

Tenant can:

* Edit reply before sending
* Disable AI per conversation
* Disable templates per conversation
* Disable AI globally

====================================================================

# AI Architectural Principles

* AI assists structured workflows
* Templates control messaging consistency
* Deterministic JSON output required
* Context-aware but secure
* Validation layer always enforced
* Human-in-the-loop supported
* Secure by design

====================================================================

End of AI Architecture Document.

====================================================================

# UI / UX Final Specification — IntegraChat

This document defines all SaaS pages, layouts, navigation structure, and user experience flows for IntegraChat.

The UI must be:

* Modern SaaS quality
* Clean & minimal
* Green-tech brand identity
* Light & Dark theme ready
* Smooth & animated
* Inspired by WhatsApp Web, Discord, Email dashboards

====================================================================

# 1. Public (Unauthenticated) Pages

These pages are visible ONLY when user is NOT logged in.

## 1.1 Home (Landing Page)

Purpose: Convert visitors into users.

Sections:

* Hero section (Headline + short paragraph)
* CTA buttons: [Login] [Sign Up]
* Features section (AI, WhatsApp integration, Structured data)
* How it works (3 steps)
* Pricing preview
* Footer (Privacy, Terms, Contact)

Style:

* Clean white / soft gradient background
* Green CTA buttons
* Glass panels for feature cards

## 1.2 About Page

Basic content only (can expand later):

* Mission statement
* Vision
* Short description of platform
* CTA: Start Now

## 1.3 Legal Pages

Basic structured content (simple text layout):

* Privacy Policy
* Terms of Service
* User Data Deletion

Layout:

* Centered readable width
* Clear headings
* Simple typography

## 1.4 Subscriptions & Plans

3–4 pricing cards:

Each card contains:

* Plan name
* Monthly price
* Bullet features
* AI usage limits
* WhatsApp limits
* CTA: [Subscribe Now]

Highlighted “Most Popular” plan with green glow border.

====================================================================

# 2. Authentication Screens

## 2.1 Create Account Page

Full screen layout:

* Left side: Cover image / gradient with heading & short pitch
* Right side: Registration form

Fields:

* Username
* Email
* Password
* Confirm password
* Create Account button

## 2.2 Login Page

Minimal centered card:

Fields:

* Username or Email
* Password
* Login button

Features:

* Error alert box with icon
* Remember me (optional)
* Forgot password (future)

====================================================================

# 3. Startup Configuration Flow

Shown after first login only.

Progress bar steps (top horizontal flow):

[About You] → [Meta Account Setup] → [Create Data Fields] → [AI Customization] → [Confirm & Overview]

UX:

* Each step scrolls smoothly to next
* Step indicator highlights active stage
* Cannot skip required steps
* Optional steps allowed to skip

====================================================================

# 4. Main App Layout (Authenticated Users)

3 Column Core Layout:

1. Sidebar (Navigation)
2. Conversation List Panel
3. Chat View Panel

Optional:
4. Right Slide Panel (Chat Details)

====================================================================

# 5. Sidebar Navigation

Main Links:

* Overview (Dashboard)
* Chats / Inbox
* Customers Structure Data
* Custom Data Fields
* AI Customization
* Meta WhatsApp Configuration
* Subscriptions & Plans
* Notifications
* Settings

Legal:

* Privacy Policy
* Terms of Service
* User Data Deletion

Behavior:

* Icons + labels
* Hover glow
* Active green highlight
* Collapsible sidebar

====================================================================

# 6. Overview (Dashboard)

Components:

* Statistic cards:

  * Total Customers
  * Total Conversations
  * Data Entries
  * AI Usage

* Graphs (messages over time)

* Recent conversations preview

Cards style:

* Soft glass surface
* Subtle shadow
* Green accent line

====================================================================

# 7. Chats / Inbox

## Conversation List Panel

Features:

* Search bar (blur input)
* Filter tabs:

  * All
  * Open
  * Waiting
  * Drafts
  * Favorites
  * Trash

Conversation Item:

* Profile thumbnail (random soft color if no image)
* Customer name
* Last message preview
* Status tag
* Unread count badge
* Favorite/star icon

Each profile color auto-generated from preset palette.

## Chat View Panel

Top Header:

* Customer name
* Status
* Action buttons

Message Area:

* WhatsApp-style bubbles
* Smooth fade-in animation
* Date separators

Input Area:

* Attachment button (📎)
* Voice message button
* Text input (rounded glass style)
* Send button (green)

## Chat Details Panel (Right Slide Panel)

Opens from right side.

Centered profile image in circle.

Details:

* Full name
* Phone number
* Tags
* Custom field values
* Conversation status
* Created date

Scrollable layout.

====================================================================

# 8. Customers Structure Data

Tabs:

* Requirements / Items
* Users

View Options:

* Grid view
* List view

Data Table:

* Rows from DB
* Edit button
* Delete button
* Status toggle

Large structured form layout for editing.

====================================================================

# 9. Custom Data Fields

Big structured form page.

Features:

* Add new field button
* Field type selector
* Required toggle
* Validation rules input
* Drag & reorder

Display like modern form builder.

====================================================================

# 10. AI Customization

Tabs:

* Personality
* Roles
* Rules
* Boundaries
* Message Templates

Layout:

* Large textarea inputs
* Toggle AI enable
* Template management table
* Save configuration button

Design:

* Clean, organized, professional

====================================================================

# 11. Meta WhatsApp Configuration

Large form layout.

Tabs (if needed):

* API Credentials
* Webhook Settings
* Phone Numbers

Big input fields with helper text.

====================================================================

# 12. Notifications Page

Basic layout:

* List of notifications
* Read/unread status
* Filter by type

Future expandable.

====================================================================

# 13. Settings Page

Sections:

* Account settings
* Password change
* Theme toggle (Light/Dark)
* Language (future)
* Delete account

Simple structured form layout.

====================================================================

# 14. Themes & Effects

Light Theme:

* Soft white backgrounds
* Light gray surfaces
* Green accents

Dark Theme:

* Deep graphite background
* Neon green highlights
* Soft glow effects

Effects:

* Hover elevation
* Active glow borders
* Blur glass panels
* Smooth 200ms animations

====================================================================

# UI / UX Principles

* Clean like WhatsApp Web
* Structured like Email dashboards
* Modern like Discord
* Green-tech premium SaaS
* Minimal but powerful
* Scalable for enterprise

====================================================================

End of UI / UX Specification.

=================== PROMT 15 ===========================================================
Massa Allah! We have finally completed the speck working now make
final prompt for AI coding assistant Copilot/Codex to start to build project.
Last making the task.md (important) and final prompt. 

=================== GPT REPLY ➡ PROMT 15 ===========================================================
# task.md — Development Roadmap (Execution Plan)

This document defines the structured build order for Copilot / Codex or any AI coding assistant.

Project Name: IntegraChat
Architecture: Multi-tenant SaaS (PHP + MySQL/MariaDB + AI + WhatsApp Cloud API)

## Phase 1 — Project Foundation

1. Initialize project structure

   * /public
   * /app
   * /config
   * /routes
   * /database
   * /views
   * /assets

2. Configure database connection

   * Use mysqli_connect()
   * Store connection in $conn variable
   * No PDO

3. Create environment config file

   * DB credentials
   * WhatsApp API config
   * AI provider config

4. Setup basic routing system

   * Public routes
   * Auth routes
   * Dashboard routes

## Phase 2 — Authentication System

1. User registration

   * Username
   * Email
   * Password (hashed)

2. Login system

3. Session management

4. Logout

5. Tenant record creation

## Phase 3 — Core Database Implementation

Implement tables:

* tenants
* users
* customers
* conversations
* messages
* custom_fields
* customer_structured_data
* message_templates
* ai_logs
* subscriptions

Ensure:

* tenant_id in all major tables
* Proper indexing
* Foreign key integrity

## Phase 4 — Dashboard & Layout

1. Build sidebar layout
2. Build dashboard metrics
3. Implement theme toggle (light/dark)
4. Create base layout template

## Phase 5 — Inbox System

1. Conversation list UI
2. Chat view UI
3. Message send endpoint
4. WhatsApp webhook handler
5. Store incoming/outgoing messages

## Phase 6 — Custom Fields & Structured Data

1. Field builder UI
2. Validation logic
3. Store structured data in JSON
4. Display structured data in customer panel

## Phase 7 — AI Integration

1. Build AI service layer
2. Prompt builder
3. Template selection engine
4. JSON validation layer
5. AI logging system

## Phase 8 — Templates & Automation

1. Template CRUD
2. Apply_when logic engine
3. Placeholder injection
4. Fallback mechanism

## Phase 9 — Subscription & Plans

1. Plans page UI
2. Subscription table
3. Feature restriction logic

## Phase 10 — Finalization

1. Security hardening
2. Input validation everywhere
3. Rate limiting
4. Error logging
5. Performance optimization

====================================================================

# FINAL PROMPT — For Copilot / Codex

You are building a production-ready SaaS platform called "IntegraChat".

Project Type:
Multi-tenant WhatsApp + AI structured data SaaS.

Tech Stack Requirements:

* Backend: Pure PHP (no framework)

* Database: MySQL or MariaDB 10.4+

* Database connection MUST use:

  $conn = mysqli_connect(...);

* No PDO

* Frontend: Clean modern SaaS UI (light/dark mode)

* Use modular file structure

Core Features to Implement:

1. Multi-tenant architecture (strict tenant isolation)
2. Authentication system (username + password)
3. WhatsApp Cloud API integration
4. Webhook handler with signature validation
5. Conversations & messages storage
6. Dynamic custom field builder
7. Structured JSON data storage (hybrid schema)
8. AI integration with:

   * Schema-based extraction
   * Template engine
   * apply_when logic
   * Context-aware replies
   * JSON-only responses
9. Message template management
10. Dashboard analytics
11. Subscription plans system

Security Rules:

* All queries must include tenant_id
* Sanitize all input
* Hash passwords
* Validate AI output JSON
* Prevent prompt injection
* Do not expose API keys

Architecture Rules:

* Keep logic separated (controllers, services, views)
* No business logic inside views
* Keep AI layer isolated
* Make system scalable

UI Requirements:

* Modern SaaS layout
* Green brand accent
* Light and Dark theme
* Sidebar + Inbox 3-column layout
* Smooth transitions

Important:

* Write clean, readable, documented code
* Use reusable components
* Follow the task.md roadmap
* Build in structured phases
* Ensure production-level structure

You are not building a prototype.
You are building a scalable SaaS product.

====================================================================

End of Development Specification.























