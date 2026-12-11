# Collaboration Management & Authorship Framework

A full-stack research collaboration, governance, and scientific publication management portal built with **Oracle Database (PL/SQL)**, **PHP 8 (`oci8`)**, **Vue.js 3**, and **Nginx** on a containerized **UNIX/Linux** architecture.

## Key Features
* **Authorship Qualification Engine (PL/SQL):** Automated evaluation of member tenure (`>= 12` service months) via stored procedures in `pkg_collab_mgmt` with transactional rollback protection.
* **Publication & Analysis Note Lifecycle:** Full CRUD and peer-review stage transitions (`DRAFT` -> `INTERNAL_REVIEW` -> `APPROVED` -> `PUBLISHED`) with `CLOB` abstract support and UNIX archive path tracking.
* **Member Profiles & Governance Tracking:** View institutional affiliations, authored publications, committee appointments, and speaker nominations per member.
* **Containerized Multi-Tier Stack:** Isolated Docker Compose services for Oracle Database 26ai Free (`FREEPDB1`), PHP-FPM with Oracle Instant Client (`oci8`), and Nginx reverse proxy.

## Architecture & Tech Stack
* **Database:** Oracle Database Free (`FREEPDB1`), relational schema (`collab_members`, `governance_records`, `research_documents`), indexes, and PL/SQL package (`pkg_collab_mgmt`).
* **Backend API:** RESTful PHP 8 endpoints using native `oci8` prepared statements, bind variables, and `OCI_RETURN_LOBS`.
* **Frontend:** Reactive Single-Page Application powered by Vue.js 3.
* **Infrastructure:** Docker, Docker Compose, Nginx (`alpine`), Linux/UNIX shell scripts.

## Project Structure
```text
collab-management-framework/
├── backend/
│   ├── api/index.php          # REST API & PL/SQL procedure bindings
│   └── config/db.php          # Oracle oci8 connection handler
├── database/
│   ├── 00_init_user.sql       # Schema user & tablespace privileges
│   ├── 01_schema.sql          # Tables, constraints & indexes
│   ├── 02_pkg_collab_mgmt.sql # PL/SQL business logic package
│   └── 03_seed_data.sql       # Initial collaboration & document records
├── docker/
│   ├── Dockerfile             # PHP-FPM + Oracle Instant Client & oci8 build
│   └── nginx.conf             # Reverse proxy & static asset routing
├── frontend/
│   └── index.html             # Vue.js 3 single-page portal
└── docker-compose.yml         # Multi-container orchestration
```

## Quick Start (Docker)
1. **Start the stack:**
   ```bash
   docker compose up -d --build
   ```
2. **Initialize the Oracle schema and PL/SQL package:**
   ```bash
   docker exec -i collab-oracle sqlplus -s sys/SysPass123@//localhost:1521/FREEPDB1 as sysdba < database/00_init_user.sql
   docker exec -i collab-oracle sqlplus -s collab_app/StrongPass123@//localhost:1521/FREEPDB1 < database/01_schema.sql
   docker exec -i collab-oracle sqlplus -s collab_app/StrongPass123@//localhost:1521/FREEPDB1 < database/02_pkg_collab_mgmt.sql
   docker exec -i collab-oracle sqlplus -s collab_app/StrongPass123@//localhost:1521/FREEPDB1 < database/03_seed_data.sql
   ```
3. **Open the portal:** Navigate to `http://localhost:8080`.
