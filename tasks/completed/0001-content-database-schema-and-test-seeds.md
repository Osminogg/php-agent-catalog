---
title: "Create content database schema and test seeds"
id: "0001"
status: completed
created: 2026-12-27
---

# 0001 — Create Content Database Schema and Test Seeds

## Request

Create database structures and migrations for categories, articles, and their many-to-many relationship. Add test seed data, with one command to populate the tables and one command to clear them.

## Goal

Provide a versioned database schema and repeatable seed setup and cleanup without implementing application or content-management behavior.

## Scope

- Add Phinx migration(s) for:
  - `categories`: identifier, name, description, `created_at`, `updated_at`, and `is_active`.
  - `articles`: identifier, title, description, text, absolute `image_url`, view count, `is_active`, `created_at`, and `updated_at`.
  - `article_categories`: article and category identifiers to represent the many-to-many relationship.
- Add test seed data for categories, articles, and their associations. Include an article associated with multiple categories.
- Use `public/placeholder.jpeg` as the image target in seed data, stored as an absolute URL. The current local URL is `http://localhost:8080/placeholder.jpeg`.
- Add one documented command to populate the development database with seed data.
- Add one documented command to clear the task's tables in the development database.
- Keep the work limited to database structures, migrations, test seeds, their commands, and appropriate database tests/documentation.

## Out of Scope

- Controllers, services, repositories, pages, or content-management behavior.
- Additional domain tables or fields not listed in this task.
- Any production database changes or cleanup.

## Acceptance Criteria

- [x] Phinx migration creates the three requested tables and the many-to-many foreign-key relationship.
- [x] Categories and articles include `created_at`, `updated_at`, and `is_active` fields.
- [x] Article images are stored as absolute URLs; test seeds point to `http://localhost:8080/placeholder.jpeg`.
- [x] Test seeds populate all three tables and associate at least one article with multiple categories.
- [x] `composer db:seed` populates the development database with seed data.
- [x] `composer db:clear` clears the task's tables in the development database and refuses to run outside development.
- [x] Appropriate database tests cover migrations, seed relationships, and cleanup behavior without modifying production data.
- [x] The commands and schema are documented in English.

## Decisions

- Store image references in an absolute `image_url` field, not as binary data or a relative path.
- Use `created_at` and `updated_at` timestamps for both categories and articles.
- Use a boolean `is_active` field for both categories and articles.
- Target the development database for both seed and clear commands. Production must never be targeted.
- Use the command names `composer db:seed` and `composer db:clear`.
- Use the public placeholder at `public/placeholder.jpeg` for seeded article image URLs.

## Implementation Plan

- Add the Phinx migration(s) for the three tables and their constraints.
- Add seed data and guarded one-command seed and clear entry points for the development database.
- Add database tests and documentation.
- Run PHPUnit, PHPStan, and PHP-CS-Fixer.

## Implementation Notes

User approved starting this task on 2026-12-27. A single migration, `20261227000100_create_content_tables.php`, is applied to the development database. Required fields and defaults were verified in MySQL. The seed command populated 3 categories, 2 articles, and 4 associations on repeat runs. The clear command emptied all three development tables, which were reseeded after verification.

The same migration is applied to the dedicated testing database. Integration tests check the schema, repeatable seed behavior, relationships, cleaner behavior, and the clear command's environment guard. Documentation was updated in the README and database guide.

## Verification

- [x] Migration applied to development; schema nullability and defaults verified.
- [x] `composer db:seed`: repeated without duplicate seed records.
- [x] `composer db:clear`: removed all records from the three development tables; seed data was restored afterward.
- [x] `composer test`: 13 tests, 38 assertions passed, using the dedicated testing database.
- [x] `composer analyse`: no errors.
- [x] `composer cs-check`: no fixes required.

## Review

Task was approved by the user for completion on 2026-12-27.
