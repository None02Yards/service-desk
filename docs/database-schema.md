# Database Schema

PostgreSQL is the source of truth. Internal relationships use bigint identity keys; tickets expose a ULID rather than sequential database IDs.

## Organization and identity

| Table | Purpose | Important columns / constraints |
|---|---|---|
| users | Requesters, technicians and administrators | name, email unique, password, department_id nullable, team_id nullable, is_active |
| departments | Organization units | name unique, code unique |
| teams | Operational groups | department_id FK, name, code; unique(department_id, name) |
| roles | Authorization roles | name unique, guard_name |
| permissions | Individual abilities | name unique, guard_name |
| role_user | User-role pivot | user_id, role_id; unique pair |
| permission_role | Role-permission pivot | permission_id, role_id; unique pair |

Role and permission tables are authorization data; Laravel policies and gates can protect the first release before introducing a permissions package.

## Ticket reference data

| Table | Purpose | Important columns / constraints |
|---|---|---|
| ticket_categories | Hierarchical classification | parent_id self-FK nullable, name, is_active |
| ticket_statuses | Configurable workflow states | key unique, label, is_terminal, sort_order |
| ticket_priorities | Ordered priority scale | key unique, level unique, response/resolution target hints |

Seed statuses: new, open, pending, resolved, closed. Seed priorities: low, normal, high, critical. Status transitions are enforced in application code, not by trusting a submitted status ID.

## Ticket core

### tickets

- id bigint primary key
- public_id char(26) unique (ULID)
- ticket_number varchar(32) unique
- requester_id FK users (required)
- assignee_id FK users (nullable)
- team_id FK teams (nullable)
- category_id FK ticket_categories (nullable)
- status_id FK ticket_statuses
- priority_id FK ticket_priorities
- type varchar(24): incident or service_request
- source varchar(24): portal, email, phone, agent, api
- subject varchar(180)
- description text
- first_response_due_at, resolution_due_at timestamptz nullable
- first_responded_at, resolved_at, closed_at timestamptz nullable
- created_at, updated_at, deleted_at timestamptz

Indexes: (status_id, priority_id, created_at), (assignee_id, status_id, updated_at), (team_id, status_id, created_at), (requester_id, created_at). Unique indexes on public_id and ticket_number.

### ticket_comments

- id, ticket_id FK, author_id FK users
- body text
- is_internal boolean default false
- created_at, updated_at

Index (ticket_id, created_at). Internal notes must never be returned to requester-facing views.

### ticket_activity_logs

- id, ticket_id FK, actor_id FK users nullable
- event varchar(80)
- old_values jsonb nullable, new_values jsonb nullable
- created_at (append-only)

Index (ticket_id, created_at). Store structured changes, not secrets or full sensitive request payloads.

## SLA

### sla_policies
- id, name, is_active
- priority_id FK ticket_priorities nullable (null means any priority)
- first_response_minutes integer
- resolution_minutes integer
- calendar_type varchar(20): calendar or business
- created_at, updated_at

### ticket_sla_records
- id, ticket_id FK unique
- policy_id FK sla_policies nullable
- policy_snapshot jsonb
- response_due_at, resolution_due_at timestamptz
- first_responded_at, resolved_at timestamptz nullable
- response_breached_at, resolution_breached_at timestamptz nullable
- created_at, updated_at

A record snapshots target values at ticket creation/activation. Policy edits must not silently change active or historical tickets.

Business-hour calendars and holiday exceptions are a subsequent schema increment; adding minutes to a timestamp does not correctly model business hours.

## Assets

### assets
- id, inventory_tag varchar(64) unique
- name, asset_type varchar(40), serial_number nullable
- status varchar(24), assigned_user_id FK users nullable
- purchased_at date nullable, warranty_expires_at date nullable
- created_at, updated_at, deleted_at

### ticket_asset
- ticket_id FK, asset_id FK, linked_by FK users
- created_at
- unique(ticket_id, asset_id)

## Integrity and lifecycle rules

1. Deleting a user must not erase tickets or audit history. Use restricted deletion or nullable historical actor references where appropriate.
2. A ticket must always have a requester, status and priority.
3. Ticket public identifiers and ticket numbers are unique.
4. Comments are scoped to a ticket and retain their author.
5. Audit rows are append-only.
6. SLA snapshots are immutable except for clock/result fields.
7. Ticket state changes and their activity rows are committed atomically.
8. A resolved ticket may be reopened only through an explicit transition rule.
9. Internal comments are visible only to authorized staff.
10. Use soft deletes for operational records only where recovery is meaningful; never soft-delete audit evidence.