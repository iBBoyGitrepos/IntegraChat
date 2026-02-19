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

```json
{{customer_name}}
{{case_id}}
{{missing_fields}}
{{tenant_name}}
```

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