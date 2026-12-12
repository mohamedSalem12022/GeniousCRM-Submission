# Testing report

Used `laravel-testing` for the pre/post PHPUnit comparison. The project uses PHPUnit 11 and Laravel 12, so the tests follow the project's existing framework and use database refresh and supported HTTP assertions.

| Run | Tests | Outcome |
| --- | ---: | --- |
| Upstream application with the same four audit regression tests | 36 | 4 expected failures, 32 passing tests |
| Fixed application | 36 | All passed, 81 assertions |

The regression suite uses synthetic 2FA fields, empty and oversized search input, registration with a missing role, and fixed-date dashboard fixtures. Existing tests cover login, authorization for guests, and contact, lead and deal CRUD. Laravel migrations and default seeding completed on an isolated local SQLite database. PHP 8.5.13 was used because the locked packages accept 8.4–8.5. Windows application control blocked the Fileinfo DLL in the portable runtime, so the local Composer install skipped that extension check. File upload and MIME detection are outside the verified scope and a full installation still requires Fileinfo.
The HTTP behavior is verified through Laravel feature tests and the assets through Vite builds. An interactive browser smoke test was not completed on this host.
