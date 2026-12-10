# Standards for Showroom v3: move to Keystone 3, Keen 3 and Cortex 3

| Standard | File | Source | Why it applies |
| --- | --- | --- | --- |
| architecture/dependencies | vendor/refactor-circus/standards/standards/architecture/dependencies.md | refactor-circus/standards@dev-main | Keen moves into `require` (suite direction, Standards PR #4); Cortex is `require-dev` only; Impex stays optional behind `ImpexIntegration::active()` |
| architecture/service-providers | vendor/refactor-circus/standards/standards/architecture/service-providers.md | refactor-circus/standards@dev-main | `boot()` loses `registerCortex()`/`loadHistoryRoutes()` and gains the Keen history rule; domain providers' `booted()` guards |
| architecture/configuration | vendor/refactor-circus/standards/standards/architecture/configuration.md | refactor-circus/standards@dev-main | Banners for `routes.middleware`, `audit`, `cortex`; sections and defaults kept |
| architecture/public-api | vendor/refactor-circus/standards/standards/architecture/public-api.md | refactor-circus/standards@dev-main | Major release: removed tool class, moved interfaces, CHANGELOG/UPGRADE |
| http/routes | vendor/refactor-circus/standards/standards/http/routes.md | refactor-circus/standards@dev-main | `showroom.history.index` keeps its path, name and middleware under Keen |
| http/authorization | vendor/refactor-circus/standards/standards/http/authorization.md | refactor-circus/standards@dev-main | History rule unchanged (`showroom.history.view`, `view`/`viewAny`) |
| testing/arch-tests | vendor/refactor-circus/standards/standards/testing/arch-tests.md | refactor-circus/standards@dev-main | Source scan for removed Keystone names |
| testing/test-layers | vendor/refactor-circus/standards/standards/testing/test-layers.md | refactor-circus/standards@dev-main | Base/Keen/Cortex test cases; history cases move to the Keen suite |
