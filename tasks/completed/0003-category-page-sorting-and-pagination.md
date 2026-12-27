---
title: "Build category page with sorting and pagination"
id: "0003"
status: completed
created: 2026-12-28
---

# 0003 — Build Category Page with Sorting and Pagination

## Request

Add a category page that displays the category name and description, all active articles in that category, sorting by views and publication date, and pagination.

## Goal

Let visitors browse active articles for one category and choose how they are ordered, with results split across pages.

## Scope

- Add `GET /categories/{categoryId}` using the existing layered architecture and Smarty templates.
- Display the category name and description.
- Display only active articles associated with the requested category.
- Provide selectable sort modes for views and publication date, each with ascending and descending directions. Use `created_at` as the publication date and `id` as a stable tie-breaker in the same direction.
- Default to publication date descending.
- Paginate results with 12 articles per page, displayed in rows of three cards. Preserve the selected sort mode and direction when navigating between pages.
- Return a 404 response when the category does not exist or is inactive.
- Add appropriate tests for category lookup, active-article filtering, sort modes, pagination, and rendered output.

## Out of Scope

- Article detail pages or content administration.
- Database schema changes.
- Changing the homepage category sections.

## Acceptance Criteria

- [x] `GET /categories/{categoryId}` displays the requested active category's name and description.
- [x] Only active articles associated with that category appear.
- [x] Visitors can sort by views or publication date, in either ascending or descending order.
- [x] Publication date sorting uses `created_at`; ties are resolved by `id` in the selected direction.
- [x] Results show at most 12 articles per page in rows of three, with working pagination controls.
- [x] Pagination links preserve the selected sort mode and direction.
- [x] Missing and inactive categories return 404.
- [x] Dynamic values are safely escaped in the rendered page.
- [x] Appropriate tests pass, along with `composer analyse` and `composer cs-check`.

## Implementation Plan

- Add route parameters to `Request` and dispatch the category route.
- Add the category page controller, service, repository, DTOs, and Smarty template.
- Support safe whitelisted sorting and 12-item pagination with sort state preserved in links.
- Add integration coverage using only the dedicated test database.
- Update architecture documentation and run the required test and analysis commands.

## Implementation Notes

Implemented the category page with active article filtering, view/date sorting in both directions, 12-item pagination, and 404 responses for missing or inactive categories. Added integration coverage and updated architecture documentation.

## Verification

- [x] `composer test`: 18 tests and 82 assertions passed against the dedicated test database.
- [x] `composer analyse`: no errors.
- [x] `composer cs-check`: no fixes required.

## Review

Task was approved by the user for completion on 2026-12-28.
