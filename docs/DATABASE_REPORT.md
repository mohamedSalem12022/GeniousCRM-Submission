# Database audit

Used `laravel-database-optimization` to check eager loading, selectivity, and repeated query work. Representative CRM list and user listing code already eager loads relationships where those lists use them. The confirmed optimization concerns repeated dashboard counts.

| Issue | Baseline | After | Verification |
| --- | ---: | ---: | --- |
| Dashboard statistics issue two separate counts each against leads and deals | 6 queries | 4 queries | Laravel query log around the same dashboard controller with the same SQLite fixtures |

Conditional aggregates combine total and deadline counts on each of the two tables. Values are bound and the existing open-status and soft-delete filters are preserved. Tests cover today, the seventh day, dates outside the window and terminal or soft-deleted records. The count excludes framework middleware and Inertia shared props. Reviewed index opportunities; no index was added without a workload and query-plan measurement to support one.
