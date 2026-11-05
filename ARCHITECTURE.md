# DeKUT Attachment Platform — Architecture Reference

> Generated for AI context. < 400 lines. Update when schema changes.

---

## Overview

Laravel 11 monolith for DeKUT Industrial Attachment management. Core domains: **Student Placement** (opportunities, applications, logbooks, assessments), **University Oversight** (HOD/CoD workflows, letters, distress protocol), **Industry Portal** (company vetting, project viewing, NDA), **Analytics** (anonymized metrics, epidemic opt-in). DeKUT-specific extensions: Distress escalation, Epidemic broadcast, IP-aware project exposure, KDPA consent.

---

## Directory Tree

```
app/Models/                    # 30 Eloquent models
database/
---

## Full File Index

### Models (`app/Models/`)

| File | Purpose | Key Logic | Depends On | Security Note |
|------|---------|-----------|------------|---------------|
| AdministrativeUnit.php | Hierarchical org units (Univ→Dept→Programme) | Adjacency list (parent_code), scopes for level/departments/programmes | — | Public org structure |
| AlumniOutcome.php | **DeKUT-specific** tracer study (alumni employment survey) | Survey rounds (6/12/24mo), satisfaction/relevance scores, consent_gate | User | KDPA consent_research flag; anonymize for metrics |
| Application.php | Student application to opportunity | Status workflow (pending/accepted/rejected), links Student+Opportunity | Opportunity, Student, User | Cover letter PII |
| Attachment.php | Attachment session (cohort/timebox) | Slug, date range, is_active; owns students, lecturers, opportunities | — | — |
| AttachmentAssessment.php | Dual-rubric evaluation (lecturer + industrial) | 7 lecturer + 19 industrial fields, calculated totals | AttachmentStudent, Lecturer, IndustrialSupervisor | Marks are sensitive; restrict to assessors |
| ConsentRecord.php | **KDPA** granular consent ledger | consent_type, version, granted/revoked timestamps, IP/UA | User | **Critical** — legal compliance; immutable grant log |
| DailyReport.php | Daily logbook entry (student-authored) | Hours, flexible field_values (JSON), supervisor sign-off, HOD approval | User (student), WeeklyReport | Hours + activity PII; offline_id for sync |
| DekutCollaborationHub.php | **DeKUT-specific** events/hubs (renamed from engagement_forums) | Virtual/physical/hybrid, target_fields (taxonomy), capacity, status lifecycle | User (organizer), ForumRegistration | Public events; registration PII |
| DistressEscalationRule.php | **DeKUT-specific** escalation policy engine | Trigger→roles/channels matrix; dept-specific + university-wide fallback | AdministrativeUnit (optional) | **Critical** — student safety; audit every change |
| DistressMessage.php | **DeKUT-specific** student distress report | Severity/status workflow, HOD ack/resolve/escalate, audit trail | User (student, hod, ack, resolve) | **Critical** — mental health data; encrypt at rest |
| EpidemicBroadcast.php | **DeKUT-specific** targeted alumni broadcast | Skills/county targeting, delivery metrics, sender audit | User (sender) | Opt-in only (EpidemicOptin); no PII in message |
| EpidemicOptin.php | **DeKUT-specific** alumni comms consent | Professional type, skills[], counties[], active toggle | User | **Critical** — KDPA consent; double-opt-in pattern |
| FieldTaxonomy.php | Hierarchical field/skill taxonomy | Adjacency list, level, display_order, active filter | — | Public reference data |
| FinalReport.php | End-of-attachment final report | Submission flag, links AttachmentStudent | AttachmentStudent | Academic record; student-owned |
| ForumRegistration.php | Registration for collaboration hubs | Role (student/hr/admin/speaker), attended flag, feedback | DekutCollaborationHub, User | Links student↔event; attendance PII |
| IndustrialSupervisor.php | Company-appointed supervisor profile | Links User + Company; owns AttachmentStudents | User, Company | Contact details; company-scoped |
| JobGrade.php | DeKUT public service grade ↔ allowance | Group, grade code, designation, daily_allowance, applies_to | — | Public salary scale |
| Lecturer.php | Academic staff profile | User, Department, JobGrade (via grade code), budgets | User, AdministrativeUnit, JobGrade | Staff PII; internal only |
| LecturerAssigment.php | Lecturer→Student→Company visit assignment | Triple link for site visits | AttachmentLecturer, AttachmentStudent, Company | Visit schedule; lecturer-only |
| LetterRequest.php | **DeKUT-specific** CoD/HoD letter workflow | Draft→HOD→CoD→Signed→Dispatched; template_data, PDF, signatures | User (student, hod, cod), Company, LetterTemplate | **Critical** — official letters; CoD signature = legal |
| LetterTemplate.php | Parameterized letter templates (per dept) | Variables schema, versioning, active flag, creator | AdministrativeUnit (optional), User | Template content not sensitive |
| Location.php | Geographic hierarchy (County→SubCounty→Town) | Adjacency list, lat/lng, companies link via code | — | Public geographic data |
| LogbookEntry.php | Structured daily logbook entry (schema-driven) | Field_values per LogbookSchema, supervisor/HOD sign-off, offline sync | User (student), Company, LogbookSchema | **Critical** — academic record; offline_id = sync token |
| LogbookSchema.php | Per-department logbook field definitions | Field types (text/select/signature/file), required, order | AdministrativeUnit | Defines PII fields; schema changes = migration |
| MetricsSnapshot.php | Anonymized analytics snapshots | snapshot_date, metric_type, dimension/value, k-anon/DP method | — | **Critical** — must anonymize; sample_size ≥ k |
| Opportunity.php | Company attachment listing | Paid/free, stipend, slots, field_tags, program_code, expiry | User (company), Application | Stipend + requirements; public if vetted |
| ProjectView.php | Company view of student project (IP-aware) | NDA gate, plan_tier_at_view, view_count, visibility rules | StudentProject, User (company) | **Critical** — IP exposure; NDA + tier enforcement |
| Role.php | RBAC roles (student, industry, university, admin) | Slug, description, many-to-many User | User (pivot role_user) | **Critical** — authZ source of truth |
| Student.php | Student academic profile | User, Programme, Supervisor, reg_no, attachment_status, company | User, AdministrativeUnit, Company | RegNo + status PII; FERPA-like |
| StudentLocation.php | GPS check-ins (mobile/manual/company) | Lat/lng, accuracy, share_with_hod toggle, source | User | **Critical** — live location; opt-in share_with_hod |
| StudentProject.php | Student project showcase (IP-aware) | Problem/solution, IP ownership, HOD approval, visibility tiers | User (student, hod) | **Critical** — IP; brief_solution public, full_solution gated |
| User.php | Core auth + profile (student/industry/university/admin) | KDPA consent[], insurance, offline_logbook_sync_token, roles | Role (pivot), Student, Lecturer, IndustrialSupervisor | **Critical** — passwords hashed, national_id_hash, kdpa_consent hidden |
| WeeklyReport.php | Weekly logbook synthesis | Student+AttachmentStudent+week, approval workflow (industrial→lecturer) | Student, AttachmentStudent, DailyReport | Aggregated academic record |
| AttachmentLecturer.php | Lecturer allocation to session/department | Links Attachment, Department, JobGrade, User, Lecturer | Attachment, AdministrativeUnit, JobGrade, User, Lecturer | Budget claims flow from here |
| AttachmentStudent.php | Student placement record (core join) | Links Attachment, Student, Company, Lecturer, Supervisor; logbook access | Attachment, Student, Company, Lecturer, AttachmentLecturer, IndustrialSupervisor | Location + company PII; HOD access only |
| Budget.php | Lecturer travel budget per allocation | students_count × days × transport; links to AttachmentLecturer | AttachmentLecturer, User | Financial; auditor access |
| Company.php | Industry partner profile | Vetting workflow (pending/approved), plan_tier, KRA verification, location hierarchy | Location (county/subcounty/town) | KRA PIN, contact info; vetted companies only see projects |
| WeeklyReport.php | Weekly logbook synthesis | Student+AttachmentStudent+week, approval workflow (industrial→lecturer) | Student, AttachmentStudent, DailyReport | Aggregated academic record |

### Migrations (`database/migrations/`)

| File | Purpose | Key Logic | Depends On | Security Note |
|------|---------|-----------|------------|---------------|
| 0001_01_01_000000_create_users_table.php | Core auth table | role, phone, national_id_hash, kdpa_consent, insurance, offline_sync_token | — | **Critical** — password hash, hidden fields |
| 0001_01_01_000001_create_cache_table.php | Laravel cache | key, value, expiration | — | Ephemeral |
| 0001_01_01_000002_create_jobs_table.php | Queue jobs | payload, queue, attempts | — | May contain PII in payload |
| 20_01_00_125343_create_roles_table.php | RBAC roles | name, slug, description | — | **Critical** — authZ seed data |
| 2025_09_02_121624_create_students_table.php | Student profile | user_id, program_id, supervisor_id, reg_no, status, company | users, administrative_units | RegNo PII |
| 2025_09_02_121625_create_industrial_supervisors_table.php | Supervisor profile | user_id, company_id | users, companies | Contact PII |
| 2025_09_02_121625_create_lecturers_table.php | Lecturer profile | user_id, department_id, staff_number, job_grade | users, administrative_units | Staff PII |
| 2025_09_02_121626_create_admins_table.php | Admin profile (legacy) | user_id, department_id | users, administrative_units | Deprecated? |
| 2025_09_06_190155_create_daily_reports_table.php | Daily logbook | registration_number, week_id, report_date, hours, activities | weekly_reports | Student activity PII |
| 2025_09_11_164937_create_opportunities_table.php | Company listings | company_id, title, stipend, slots, field_tags, expiry | users (as company) | Public if vetted |
| 2025_09_18_120335_create_attachments_table.php | Session cohort | slug, start/end, is_active | — | — |
| 2025_09_18_120708_create_companies_table.php | Company profile | name, KRA, sector, vetting_status, plan_tier, location FKs | locations | KRA PIN sensitive |
| CompanyDocument.php | Uploaded company docs (certificates, licenses) | Type enum, verification status, uploader/verifier audit trail | Company, User (uploader, verifier) | Legal docs; verify before trust |
| ConsentRecord.php | **KDPA** granular consent ledger | consent_type, version, granted/revoked timestamps, IP/UA | User | **Critical** — legal compliance; immutable grant log |
  migrations/                  # 29 migrations (incl. 3 new renames)
  seeders/                     # 7 seeders
```