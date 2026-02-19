# 001-integrachat/database/schema.md

## Environment Configuration (.env reference)

Database connection must use:

DB_CONNECTION=mysql  
DB_HOST=127.0.0.1  
DB_PORT=3306  
DB_USER=root  
DB_PASS=  
DB_NAME=integrachat  

AI coding assistant: must NOT modify environment credentials.  
AI coding assistant: can generate migrations, indexes, constraints, and improvements only.

---

# Database Architecture Strategy

Model: Hybrid (Indexed Core Columns + JSON Flexible Storage)

Goals:

- Strong multi-tenant isolation  
- Flexible dynamic fields  
- Good query performance  
- Scalable SaaS growth  
- AI-assisted schema evolution  

---

# AI Schema Authority Rule

AI coding assistant is allowed to:

- Add missing technical fields (timestamps, indexes, constraints)
- Add foreign keys if missing
- Normalize inconsistent field types
- Add minimal required audit/security fields
- Suggest performance improvements
- Add soft delete support if needed
- Optimize indexes

AI coding assistant must NOT:

- Remove tenant isolation
- Remove required tenant_id columns
- Modify DB credentials
- Create global shared tables without tenant_id

If tables or fields are missing, minimal, inconsistent, or technically unsafe, AI is authorized to fix and improve them.

---

# 1. Core Tables

## tenants

- id (PK, bigint auto increment)
- username (varchar 150, unique, indexed)
- password_hash (varchar 255)
- status (enum: active/suspended)
- created_at (timestamp)
- updated_at (timestamp)

---

## whatsapp_configs

- id (PK)
- tenant_id (FK → tenants.id, indexed)
- phone_number_id (varchar 100, indexed)
- access_token_encrypted (text)
- verify_token (varchar 150)
- display_name (varchar 150)
- status (enum: active/inactive)
- created_at (timestamp)
- updated_at (timestamp)

One tenant can have multiple WhatsApp numbers.

---

## customers

- id (PK)
- tenant_id (FK, indexed)
- whatsapp_config_id (FK, indexed)
- phone_number (varchar 30, indexed)
- name (varchar 150, nullable, indexed)
- email (varchar 150, nullable, indexed)
- status (enum: active/blocked)
- created_at (timestamp)
- updated_at (timestamp)

---

## conversations

- id (PK)
- tenant_id (FK, indexed)
- customer_id (FK, indexed)
- whatsapp_config_id (FK, indexed)
- status (enum: open/closed/pending, indexed)
- last_message_at (timestamp, indexed)
- created_at (timestamp)
- updated_at (timestamp)

---

## messages

- id (PK)
- tenant_id (FK, indexed)
- conversation_id (FK, indexed)
- direction (enum: incoming/outgoing)
- message_type (enum: text/image/audio/video/document)
- message_text (longtext, nullable)
- media_url (text, nullable)
- raw_payload (json)
- created_at (timestamp, indexed)

---

# 2. Dynamic Schema Tables

## custom_fields

- id (PK)
- tenant_id (FK, indexed)
- label (varchar 150)
- field_key (varchar 150)
- data_type (enum: string/text/number/boolean/date/enum)
- max_length (int, nullable)
- required (boolean default false)
- validation_rules (json, nullable)
- ai_instruction (text, nullable)
- status (enum: active/inactive)
- sort_order (int default 0)
- created_at (timestamp)
- updated_at (timestamp)

Unique constraint:
- (tenant_id, field_key)

---

## customer_structured_data

Hybrid model:

- id (PK)
- tenant_id (FK, indexed)
- customer_id (FK, indexed)
- conversation_id (FK, indexed, nullable)
- core_data_json (json)
- ai_meta_json (json)
- created_at (timestamp)
- updated_at (timestamp)

Explanation:

- core_data_json → key/value map of custom fields  
- ai_meta_json → classification, confidence score, processing notes  

---

## message_templates

- id (UUID PK)
- tenant_id (indexed)
- name (varchar 150)
- message_content (text)
- apply_when (varchar 255)
- priority (int default 0)
- tone_override (varchar 50 nullable)
- status (enum: active/inactive)
- created_at (timestamp)
- updated_at (timestamp)

Indexes:

- (tenant_id)
- (tenant_id, status)
- (tenant_id, apply_when)

---

# 3. Performance Indexing Strategy

Required indexes:

- tenant_id on all tenant-owned tables  
- phone_number on customers  
- (tenant_id, field_key) on custom_fields  
- conversation_id on messages  
- status on conversations  
- last_message_at on conversations  

AI may add composite indexes if query performance requires it.

---

# 4. Data Isolation Rule (CRITICAL)

Every query MUST include:

WHERE tenant_id = ?

No global queries allowed.  
No cross-tenant joins allowed.  
No shared cache without tenant scoping.
