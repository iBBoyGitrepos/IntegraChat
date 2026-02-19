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