Partitioning & Archival Plan — bookings / payments / driver_wallet_transactions
===============================================================

Goal
----
Design a safe, reversible, production-ready plan to partition large time-series tables so the primary working set remains small and queries (especially date-range queries) are fast. This plan is staged: design → staging apply → load test → production rollout.

Target tables
-------------
- `bookings` (heavy write + read, time-series via `created_at` / `completed_at`)
- `payments` (time-series via `created_at`)
- `driver_wallet_transactions` (time-series via `created_at`)

Partitioning strategy (recommended)
----------------------------------
- Partition by RANGE on a DATE column (use `DATE(created_at)` or `TO_DAYS(created_at)`) with monthly partitions.
- Monthly partitions make archiving old months trivial and predictable.
- Keep a rolling window of N months in primary DB (e.g., 6–12 months) and archive older partitions to a separate archival DB or export to compressed Parquet/CSV and store on S3.

High-level safe rollout steps
----------------------------
1. Prepare staging environment (clone production schema + representative size or traffic).
2. Add instrumentation and backups: enable binary logs, take logical backups of affected tables.
3. Create partitioning plan scripts (SQL or pt-online-schema-change wrappers).
4. Apply partitioning on staging during a maintenance window; validate with queries and load test.
5. Implement archival job to detach/drop old partitions and move their data to archive storage (S3 or separate DB).
6. Schedule partition creation for future months (keep one future empty partition).
7. Rollout to production during low traffic using online DDL (pt-online-schema-change) or native ALTER with ALGORITHM=INPLACE where supported.

Detailed safe approach (step-by-step)
------------------------------------
A) Preparation
- Add a `partition_key` computed column (optional) to simplify partitioning expressions.
- Ensure all datetime columns used (`created_at`, `completed_at`) are NOT NULL or provide a coalesced expression in the partition definition.

B) Staging migration (example)
1. Create partitions on staging with SQL (MySQL >=5.7 / 8.0 syntax shown):

-- Example: convert bookings into RANGE partitions per month (pseudo-SQL)
-- NOTE: converting existing big tables requires copying; use pt-online-schema-change to avoid locks.
ALTER TABLE bookings
  PARTITION BY RANGE ( TO_DAYS(created_at) ) (
    PARTITION p2025_09 VALUES LESS THAN (TO_DAYS('2025-10-01')),
    PARTITION p2025_10 VALUES LESS THAN (TO_DAYS('2025-11-01')),
    PARTITION p2025_11 VALUES LESS THAN (TO_DAYS('2025-12-01')),
    PARTITION pmax VALUES LESS THAN (MAXVALUE)
  );

- When the table is too large for direct ALTER, use pt-online-schema-change:
pt-online-schema-change --user=root,D=driver_app,t=bookings --alter "PARTITION BY RANGE (TO_DAYS(created_at)) ..." --alter-foreign-keys-method=rebuild_constraints --execute

C) Archival job
- When a partition becomes older than archive threshold (e.g., 12 months), run:
  1. CREATE TABLE archive.bookings_p2024_01 LIKE bookings;
  2. INSERT INTO archive.bookings_p2024_01 SELECT * FROM bookings PARTITION (p2024_01);
  3. Verify counts/checksums.
  4. DROP PARTITION p2024_01 FROM bookings; or use ALTER TABLE ... COALESCE PARTITION / DROP PARTITION.
- Alternatively export partition to S3 via SELECT INTO OUTFILE (CSV) then LOAD on archive DB.

D) Rollback plan
- Do not DROP partitions until archive verification completes.
- Keep archival copies for at least 30 days before permanent deletion.
- To roll back a partitioning operation done via pt-online-schema-change, restore from backup and re-run pt-online-schema-change to revert schema.

E) Query tuning & app changes
- Update long-running queries to include the partition pruning column in WHERE (created_at or completed_at) to allow MySQL to avoid scanning all partitions.
- For admin lists and dashboards, use pre-aggregated `daily_aggregates` to avoid scanning historic partitions.
- Use read-replicas for reporting queries.

F) Monitoring & validation
- Monitor slow_query_log and InnoDB metrics during and after rollout.
- Validate partition pruning is working with EXPLAIN: the `partitions` column should list a small subset.
- Monitor replication lag (if using replicas).

G) Operational notes (safeguards)
- Use pt-online-schema-change for schema changes on large tables to avoid downtime.
- If using native ALTER, prefer ALGORITHM=INPLACE and LOCK=NONE where supported.
- Test the entire flow on staging with a snapshot of production data (or a large synthetic dataset).

Next steps I'll take now
-----------------------
1. Draft the exact ALTER + pt-online-schema-change commands for your environment (based on MySQL version) and add them to the repo as `scripts/partitioning/*.sh`.
2. Create a staging checklist with rollback commands and monitoring queries.
3. Continue slow-log collection and when the summary becomes available I will produce the prioritized optimization list and then implement covering indexes via online DDL.

Questions before production rollout
----------------------------------
- Which retention window do you want for the primary DB working set (6 / 12 / 24 months)?
- Do you have S3 or an archival DB available for storing old partitions?
- What MySQL version and whether pt-online-schema-change is allowed on production (we will prefer pt for large tables)?


