# Project Instructions

## Communication and Documentation

- Communicate with the user in Russian.
- Write source code and code comments in English.
- Write technical documentation in English.
- Keep this file and the project architecture guidance up to date as the foundation changes.

## Scope and Approval

- Do not start a task until the user approves it.
- Ask for user approval before each implementation step.
- Keep each change within the scope of the approved task.
- Ask before introducing major dependencies or architectural changes.
- Do not deploy or push code without explicit approval.
- Do not modify production data.

## Architecture

- Follow the lightweight layered architecture described in `docs/architecture.md`.
- Keep `public/` as the only web document root and use its single front controller.
- Use controllers for HTTP handling, services for application logic, and repositories for persistence where needed.
- Use constructor-based dependency injection and create dependencies in the Composition Root.
- Use DTOs when a concrete use case benefits from them.
- Do not add a generic repository or a custom dependency injection container.
- Keep the implementation minimal and avoid business features outside the approved task.

## PHP and Security

- Target PHP 8.3 or newer and use strict types where appropriate.
- Follow PSR-12 coding standards.
- Use PDO prepared statements for queries containing external values.
- Keep secrets in the local `.env` file; never commit secrets or expose environment values.
- Do not expose detailed errors in production responses. Log unhandled exceptions through Monolog.
- Escape dynamic HTML output by default. Keep Smarty automatic HTML escaping enabled and use `HtmlEscaper` outside templates.
- Never use user input directly in filesystem paths or template names.
- Keep source, configuration, templates, and runtime files outside the public document root.

## Tests and Checks

- Every feature task must include appropriate tests. Do not add domain-specific tests until domain features are approved.
- Use the dedicated test database. Never run tests or test migrations against a production database.
- After implementation changes, run:
  - `composer test`
  - `composer analyse`
  - `composer cs-check`
- Report the results and any failures to the user.

## Project Restrictions

- Do not implement a homepage, categories, articles, content management, or administration features unless explicitly approved in a later task.
- Do not create domain database tables until explicitly approved.
- Do not add business logic as part of infrastructure work.
