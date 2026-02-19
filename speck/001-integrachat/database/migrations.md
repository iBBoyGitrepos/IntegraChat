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