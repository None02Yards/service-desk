# Technical Architecture

## 1. Product boundary

Service Desk is an internal enterprise IT service-management application. The initial product boundary includes incident and service-request intake, ticket triage and lifecycle management, department/team ownership, SLA measurement and escalation, asset inventory, audit history and operational reporting.

Problem management, change enablement, service catalog orchestration, multi-tenancy and subscription billing are outside the first release.

## 2. Architecture style

Use a modular monolith. One Laravel deployment owns the HTTP interface, application use cases, domain rules, persistence and asynchronous jobs. Modules have explicit responsibilities and communicate through application contracts or domain events; do not introduce microservices until independent scaling or ownership is demonstrated.

Target namespaces:

- App\\Domain\\Tickets: ticket entities/value objects, state rules and domain events.
- App\\Domain\\Assignment: assignment policies and scoring.
- App\\Domain\\ServiceLevel: calendars, deadline calculation and breach rules.
- App\\Domain\\Organization: departments, teams and membership rules.
- App\\Domain\\Assets: asset lifecycle and relationships.
- App\\Application: use cases/commands, DTOs and orchestration.
- App\\Infrastructure: persistence adapters, queue and notification adapters.
- App\\Http: controllers, middleware, form requests and view models.

Laravel Eloquent is the persistence mapper. Repositories should be introduced only where they protect a meaningful domain boundary or enable alternate persistence; avoid wrapping every Eloquent call in a generic repository.

## 3. Request flow

Blade form -> route middleware -> Form Request validation -> thin controller -> application use case -> domain policy -> Eloquent transaction -> domain event -> queued listener/notification -> redirect with flash message.

Controllers must not calculate SLA deadlines, choose technicians or directly implement ticket state transitions.

## 4. Core modules

### Identity and organization
Users authenticate through Laravel. Departments own teams; users may belong to a department and optionally a team. Authorization is role/permission based and must be checked server-side on every protected operation. A requester may view their own tickets; technicians may work tickets within their permitted scope; service-desk managers may administer queues and configuration.

### Ticket management
A ticket has a stable public ULID, a human-readable ticket number, requester, optional assignee/team, category, status, priority, subject, description and lifecycle timestamps. Comments distinguish requester-visible replies from internal notes. Activity records are append-only.

Ticket status changes are made through a transition service. The service validates allowed transitions, locks the ticket row, persists the new state and audit event in one transaction, and emits an event after commit.

### Assignment
The first release supports manual assignment and a deterministic round-robin policy. A later weighted policy can score eligible technicians by skill match, active workload, availability and priority. Assignment must lock the selected ticket and relevant workload counters/rows to prevent double assignment. Store the policy and decision metadata for explainability.

### SLA
An SLA policy defines first-response and resolution targets. A ticket receives a snapshot of its applicable policy when the SLA record is created, so later policy edits do not rewrite historical commitments. Business-hours calendars and holiday exceptions are modeled separately before production-grade business-time calculations are enabled. All persisted timestamps are UTC; display timezone comes from the user's profile or organization setting.

### Assets
Assets have a unique inventory tag, type, lifecycle status and optional assigned user/location. Ticket-to-asset relationships are many-to-many. Asset history is auditable.

### Audit and reporting
Activity logs capture actor, action, subject, old/new values and timestamp. Logs are append-only at the application layer. Operational reports should query indexed transactional data initially; move expensive aggregates to scheduled snapshots only after profiling.

## 5. Database strategy

PostgreSQL is the system of record. Use bigint identity primary keys for internal joins and ULIDs for externally exposed ticket identifiers. Use foreign keys, check constraints, unique constraints and composite indexes to enforce invariants close to the data.

Important indexes:
- tickets(status_id, priority_id, created_at)
- tickets(assignee_id, status_id, updated_at)
- tickets(team_id, status_id, created_at)
- tickets(requester_id, created_at)
- ticket_comments(ticket_id, created_at)
- ticket_activity_logs(subject_type, subject_id, created_at)
- assets(inventory_tag) unique

Avoid indexing every column. Validate query plans with EXPLAIN (ANALYZE, BUFFERS) against representative data.

## 6. Reliability and concurrency

- Use DB transactions for multi-row business operations.
- Use row-level locks when two workers could mutate the same ticket/assignment.
- Use unique constraints as the final defense against duplicate identifiers.
- Dispatch notifications and integrations after commit.
- Queue email and non-critical work; never hold a database transaction open while calling a remote service.
- Make queue handlers idempotent.
- Use retry/backoff and a failed-jobs workflow.
- Keep ticket activity append-only.

## 7. Security

- Use Laravel's password hashing, CSRF protection, session security and validation.
- Apply policies/gates to ticket, comment, asset and administration actions.
- Validate uploaded file type, size and storage location; never execute uploads.
- Escape Blade output by default; avoid raw HTML rendering of user content.
- Keep secrets out of source control.
- Record privileged changes in the audit trail.
- Apply rate limits to authentication and public intake endpoints.

## 8. Testing strategy

- Unit tests: transition rules, assignment scoring, SLA deadline calculations.
- Feature tests: ticket creation, authorization, comments, assignment and closure.
- Integration tests: PostgreSQL constraints, transactions and concurrent assignment behavior.
- Browser tests: core Blade workflows once the UI is in place.
- Performance tests: ticket queue filters, dashboard aggregates and large activity histories.

Use PostgreSQL in CI. SQLite is not a substitute for validating PostgreSQL-specific constraints and locking behavior.

## 9. Delivery sequence

1. Laravel bootstrap, configuration and CI.
2. Identity, departments, teams, roles and permissions.
3. Ticket creation, listing, details, comments and activity history.
4. Ticket state transition service and assignment.
5. SLA policy snapshot and breach processing.
6. Asset inventory and ticket associations.
7. Dashboard, reporting, observability and hardening.

## 10. Explicit non-goals for the first release

No microservices, event sourcing, generic workflow builder, AI triage, multi-tenant SaaS, billing or elaborate plugin system. Add complexity only when a real use case requires it.