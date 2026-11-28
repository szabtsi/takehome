## Project

- `README.md` is the task spec (in Hungarian). Hard constraints from it:
  - Edit only `api/`, `client/`, `db-suggestions.md`, `docker-compose.yaml`.
  - Use only `api/src/Framework` for HTTP handling and database queries. Follow `ExampleController`.
  - Done means `docker compose up prod db` serves a working app on http://localhost:8300.
  - camelCase for variables, functions, parameters and fields; PascalCase for classes, types and React components.
- Write API response messages (the `{"error": ...}` texts) in Hungarian, matching the framework's existing messages.
- Write new code comments and docs in English.

## Framework gotchas

- `MySQL::queryAssoc` substitutes parameters with `str_replace`. Use named params only, never put quotes around a placeholder, and never let one param name start with another (`:city` corrupts `:cityId`).
- `Router` matches exact paths only, so pass inputs as query params. A query value can be an array, so check it with `is_string` before use.
- `Router` catches `Exception` only. A `TypeError` or other `Error` produces a fatal error instead of a JSON 500.

## Checks

Run checks inside the dev containers. Start them first with `docker compose up -d api-dev client-dev db`.

- api: `docker compose exec api-dev composer analyse` (PHPStan level 8), `docker compose exec api-dev composer format`, `docker compose exec api-dev vendor/bin/phpunit`
- client: `docker compose exec client-dev npm run lint`, `docker compose exec client-dev npm run typecheck`, `docker compose exec client-dev npm run format`

## Agent skills

### Issue tracker

Issues are tracked in GitHub Issues for szabtsi/takehome, managed with the `gh` CLI. See `docs/agents/issue-tracker.md`.

### Triage labels

Uses the five default triage labels: needs-triage, needs-info, ready-for-agent, ready-for-human, wontfix. See `docs/agents/triage-labels.md`.

### Domain docs

Single-context: one `GLOSSARY.md` and `docs/adr/` at the repo root. See `docs/agents/domain.md`.
