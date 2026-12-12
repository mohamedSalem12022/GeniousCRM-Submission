# Performance audit

Used `react-vite-best-practices` to review static imports, route splitting and the built bundle. Vite 7 supports the selected dynamic glob without migration. The entry point was eagerly importing all page modules. It now resolves the current page with a dynamic import, while preserving missing-page diagnostics.

| Cold initial JavaScript | Before gzip bytes | After gzip bytes | Reduction |
| --- | ---: | ---: | ---: |
| Login | 167959 | 129395 | 23.0% |
| Dashboard | 167959 | 135062 | 19.6% |

Builds used the same package lock and `npm run build`. The measurement sums JavaScript from the entry, selected page, and each one's recursive static imports, deduplicated by file. Each file was compressed separately with Node gzip. CSS, requests triggered after navigation, timing, memory and actual network transfer are outside these numbers. The build also removed the original greater-than-500-kB chunk warning. No additional caching was introduced. See the [database report](DATABASE_REPORT.md) for server query counts.
`node docs/measure-build.mjs public/build Modules/Auth/resources/js/Pages/Login.jsx` reproduces the Login calculation. Swap the final argument to `Modules/Core/resources/js/Pages/Dashboard.jsx` for the dashboard.
