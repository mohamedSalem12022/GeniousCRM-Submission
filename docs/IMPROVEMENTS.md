# Improvements

Upstream baseline: `03199e1`. The baseline audit and pinned skill set are recorded in [AUDIT_BASELINE.md](AUDIT_BASELINE.md). The five skills were applied against the corresponding source and indicators again after the changes.

| Priority | Finding | Before | After | Report |
| --- | --- | --- | --- | --- |
| 1 | Private 2FA attributes serialized | 2 private keys exposed by the model serializer | 0 | [Security](SECURITY_REPORT.md) |
| 2 | Partial registration on role failure | 1 leftover user row | 0 | [Code review](CODE_REVIEW_REPORT.md) |
| 3 | Search input exceeds expected length | HTTP 200 | HTTP 422 | [Testing](TESTING_REPORT.md) |
| 4 | Repeated dashboard counts | 6 controller statistic queries | 4 | [Database](DATABASE_REPORT.md) |
| 5 | All pages loaded eagerly | 167959 gzip bytes for Login | 129395 | [Performance](PERFORMANCE_REPORT.md) |

Run `php vendor/bin/phpunit --filter AuditRegressionTest` for the four PHP checks and `npm run build` for the bundle check. The baseline can be measured in a separate checkout by copying the regression test to the upstream revision before running it. Use the same lockfiles and runtime for comparison.
