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