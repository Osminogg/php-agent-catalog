---
title: "Build homepage with categories and latest articles"
id: "0002"
status: completed
created: 2026-12-27
---

# 0002 — Build Homepage with Categories and Latest Articles

## Request

Create the homepage. For every active category that has articles, show the category name, a button to all articles in that category, and up to three latest active articles.

## Goal

Provide a homepage organized by active categories, with recent active articles grouped under their category.

## Scope

- Add homepage handling at `/` using the existing lightweight layered architecture and Smarty templates.
- Display every active category that has at least one associated active article.
- For each category, show its name on the left and a visible “Все статьи” button on the right, linking to `/categories/{categoryId}`.
- Under each category heading, display up to three latest active articles associated with that category, ordered by `created_at` descending, with `id` descending as a tie-breaker.
- Display each article as an image, followed by its title and description.
- Add appropriate tests for homepage data selection and rendered output.

## Out of Scope

- Implementing the category pages linked by the buttons.
- Article detail pages or content administration.
- Database schema changes.

## Acceptance Criteria

- [x] `GET /` renders the homepage successfully.
- [x] Only active categories with at least one active associated article are displayed.
- [x] Each displayed category has its own “Все статьи” button linking to `/categories/{categoryId}`.
- [x] Each category section displays up to three latest active associated articles in descending creation order, with a stable tie-breaker.
- [x] Each article shows its image, title, and description in that order.
- [x] Dynamic values are safely escaped in the rendered page.
- [x] Appropriate tests pass, along with `composer analyse` and `composer cs-check`.

## Implementation Plan

- Add the `GET /` route, homepage controller, service, repository, and view.
- Query active categories and up to three latest active associated articles per category.
- Add SCSS and the public stylesheet for the three-card desktop row and responsive layout.
- Add integration coverage using only the dedicated test database.
- Update project documentation and run the required test and analysis commands.

## Implementation Notes

Implemented the homepage with category sections, category-specific buttons, and up to three latest active article cards per category. Added responsive styles and updated architecture documentation.

## Verification

- [x] `composer test`: 14 tests and 55 assertions passed against the dedicated test database.
- [x] `composer analyse`: no errors.
- [x] `composer cs-check`: no fixes required.

## Review

Task was approved by the user for completion on 2026-12-28.
