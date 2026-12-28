# Architecture

## Overview

The project uses a lightweight layered architecture. It keeps HTTP handling, application code, persistence, and presentation in separate areas without a framework or a custom dependency injection container.

The application includes a front controller, request and response objects, FastRoute, controllers, a Composition Root, a PDO connection factory, Monolog, Smarty, and a lightweight service and repository layer. The homepage groups active articles under active categories. Category and article pages provide the corresponding content views.

## Request Flow

1. Apache serves `public/` as the only document root and sends requests to `public/index.php`.
2. The front controller loads Composer autoloading and environment settings.
3. The Composition Root creates the logger, database connection, route dispatcher, and Smarty renderer.
4. `Request::fromGlobals()` creates a request object from PHP request globals.
5. FastRoute dispatches the method and path. `GET /` renders the homepage, `GET /categories/{categoryId}` renders a category page, `GET /articles/{articleId}` renders an article page and increments its view count, and `GET /health` reports application status. Route parameters are passed to controllers through `Request`.
6. The controller returns a `Response`, which sends the status, headers, and body.
7. `ErrorHandler` creates consistent 400, 404, 405, and 500 responses. Unhandled exceptions are logged through Monolog to standard error. Production responses do not include exception details.

The database connection is initialized during front controller startup. A database connection failure therefore produces an HTTP 500 response, including for the health route.

## Main Components

- `public/index.php` — front controller and top-level exception boundary.
- `src/Core/Request.php` — immutable HTTP request data collected from PHP globals.
- `src/Core/Response.php` — immutable HTTP status, headers, and body with a `send()` method.
- `src/Core/Router.php` — FastRoute dispatcher adapter and HTTP error response mapping.
- `src/Core/CompositionRoot.php` — centralized creation of infrastructure dependencies.
- `src/Core/Environment.php` — loads `.env` with phpdotenv and reads environment values.
- `src/Core/PdoConnectionFactory.php` — builds PDO connections with exceptions, associative fetches, native prepared statements, and a connection timeout.
- `src/Core/ErrorHandler.php` — formats HTTP errors and logs unhandled exceptions.
- `src/Core/TemplateRenderer.php` — validates template names and renders Smarty templates.
- `src/Core/HtmlEscaper.php` — HTML escaping helper for output outside Smarty templates.
- `src/Controllers/` — HTTP controller actions, including homepage, category, and article page controllers.
- `src/Services/` — application and use-case logic.
- `src/Repositories/` — database access; do not add a generic repository.
- `src/DTO/` — data transfer objects used by concrete use cases.
- `templates/` — Smarty templates, kept outside the public document root.
- `assets/scss/` — SCSS source stylesheets; compiled public styles are served from `public/assets/`.

## Composition and Dependencies

Dependencies are created explicitly in `CompositionRoot`; there is no container. Controllers receive collaborators through their constructors. Add services and repositories only when a concrete use case requires them, then wire those objects in the Composition Root.

## Templates and Output Safety

Smarty templates live under `templates/`. Compiled templates and Smarty cache files are placed in the system temporary directory, outside the web root. Automatic HTML escaping is enabled for Smarty variable output. Template names are validated before they are passed to Smarty. Use `HtmlEscaper::escape()` when producing HTML outside a template.

## Scope

The homepage displays up to three latest active articles for each active category with active articles, including each card's views and publication date. Category pages display active articles with view and publication date sorting and pagination, including the same card metadata. Article pages display article details, increment views on each successful GET, and show up to three active articles sharing one or more categories. A single Smarty renderer is shared across route controllers.
