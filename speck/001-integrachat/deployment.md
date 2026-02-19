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