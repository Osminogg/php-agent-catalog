---
title: "Audit content pages and expand seed data"
id: "0005"
status: completed
created: 2026-12-28
---

# 0005 — Audit Content Pages and Expand Seed Data

## Request

Review and correct inaccuracies in the current content pages and seed setup. Expand seed data for testing and show article views and publication dates on both the homepage and category page.

## Goal

Make the current content flows consistent and verifiable with a varied development dataset that exercises category grouping, article sorting, pagination, and activity filters.

## Scope

- Review the homepage, category page, article detail page, database queries, and development seed/clear commands for defects or unnecessary query work. Fix concrete issues within these existing flows.
- Expand development seed data to include at least five categories and 20 articles.
- Seed at least 13 active articles into one category so its category page has multiple pagination pages.
- Seed at least three categories with four or more active associated articles each.
- Associate at least three articles with multiple categories.
- Include varied `views` and `created_at` values so sorting and ordering can be checked, plus inactive records to check public filtering.
- Show each article card's view count and publication date on both the homepage and category page. Use `created_at` as the publication date.
- Keep `composer db:seed` repeatable and keep seed/clear operations restricted to the development database.
- Add or update tests and documentation as needed.

## Out of Scope

- New public pages or content-management features.
- Database schema changes or new dependencies unless separately approved.
- Changes to production data.

## Acceptance Criteria

- [x] Development seed data contains at least five categories and 20 articles.
- [x] At least one category has 13 or more active associated articles.
- [x] At least three categories have four or more active associated articles each.
- [x] At least three articles are associated with multiple categories.
- [x] Seeded view counts and publication dates vary enough to exercise sorting and ordering; inactive records are present to verify filtering.
- [x] Homepage article cards display views and publication dates.
- [x] Category page article cards display views and publication dates.
- [x] Re-running `composer db:seed` does not duplicate seed records, and `composer db:clear` remains limited to development.
- [x] Review findings in the existing homepage, category page, article page, and database queries are fixed and covered by appropriate tests.
- [x] `composer test`, `composer analyse`, and `composer cs-check` pass.

## Implementation Plan

- Review existing page queries and share one Smarty renderer across the route controllers.
- Expand the repeatable development seed with pagination, sorting, relationship, and inactive-record fixtures.
- Display views and publication dates on homepage and category article cards.
- Add or update integration tests and English documentation.
- Run the required test and analysis commands.

## Implementation Notes

Updated the seed to six categories, 33 articles, and 41 category links. Technology has 15 active associated articles; several categories have multiple active articles and records include varied views, dates, and inactive states. Added views and publication dates to homepage cards and shared Smarty renderer initialization across controllers.

Extracted article cards into `templates/components/article-card.tpl` and reused it on the homepage, category page, and article related-articles section.

## Verification

- [x] `composer db:seed`: ran twice successfully in development; counts verified as 6 categories, 33 articles, 41 associations, and 15 active Technology articles.
- [x] `composer test`: 23 tests and 123 assertions passed against the dedicated test database.
- [x] `composer analyse`: no errors.
- [x] `composer cs-check`: no fixes required.

## Review

Task was approved by the user for completion on 2026-12-28.
