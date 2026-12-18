# Tasks: Keen 4 history and lock refresh

## Group 1: Keen 4 adoption
depends on: none
files: composer.json, config/showroom.php, src/ShowroomServiceProvider.php, src/Mcp/ShowroomServer.php, phpunit.xml.dist, tests/TestCase.php, tests/Pest.php, tests/HistoryOffTestCase.php, tests/Modes/HistoryOff/HistoryOffTest.php, tests/Feature/Keen/HistoryTest.php, tests/Feature/ComposerTest.php, tests/Cortex/CortexTest.php
criteria: 1, 3, 4, 5, 6, 7, 8, 9

- [x] 1.1 Write tests for the flags, the history-off mode, Cortex's tool list, the Keen requirement and the HTTP guard
- [x] 1.2 Require Keen ^4.0, refresh the local lock, add the flags, register the route and tool
- [x] 1.3 Run composer test:unit; all green

## Group 2: Docs
depends on: 1
files: README.md, docs/09-api.md, docs/10-mcp.md, docs/13-configuration.md, UPGRADE.md, CHANGELOG.md, AGENTS.md, resources/boost/skills/showroom-development/SKILL.md
criteria: 2, 10

- [x] 2.1 Check DocsTest's config-page and wording assertions
- [x] 2.2 Update docs, upgrade guide, changelog and agent notes
- [x] 2.3 Run composer test:unit; all green
