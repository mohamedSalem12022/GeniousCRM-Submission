# Baseline audit

Upstream: https://github.com/XgeniousLLC/geniousCRM at 03199e1. The baseline source tree was clean. Five review passes used the project-local skills from AsyrafHussin/agent-skills at 6c9bfb8899adc4c00dd9fc37fcd7952079a944ee. The skill bundles contain Markdown and JSON; no third-party skill scripts ran. The Laravel 13 and Vite 8 examples were used only where their principles apply to this project's installed versions.

| Issue | File and baseline line | Severity | Suggested fix |
| --- | --- | --- | --- |
| Security: User serialization includes stored 2FA material on full model responses such as the admin users list | app/Models/User.php:53 and Modules/User/app/Http/Controllers/UserController.php:37 | High | Hide the stored secret and recovery-code hashes; keep the enabled flag available. |
| QA: global search accepts input without checking its type before trimming | Modules/Core/app/Http/Controllers/SearchController.php:34 | Medium | Validate the optional query-string field as a bounded string; preserve empty searches. |
| Architecture: registration persists an account before its required role assignment completes | Modules/Auth/app/Http/Controllers/RegisterController.php:56 | Medium | Put creation and role assignment in one transaction; publish the Registered event after commit. |
| Database: dashboard computes active counts and deadline counts with separate queries against the same leads and deals | Modules/Core/app/Http/Controllers/DashboardController.php:33 | Medium | Use conditional aggregates under the existing active/soft-delete scopes. |
| Performance: all Inertia pages bundle eagerly | resources/js/app.jsx:23 | Medium | Use route-level dynamic imports. |

The contact pagination label is a candidate false positive: it originates in the Laravel paginator, whose window keys are page numbers and whose previous/next labels are translations. The search SQL raw expression binds the value, so the raw API call alone is not evidence of SQL injection. Search services were checked for access middleware, routing and model selection; no dynamic security exploit checks formed part of this audit.
