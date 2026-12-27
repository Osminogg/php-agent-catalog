---
title: "Build article detail page and related articles"
id: "0004"
status: completed
created: 2026-12-28
---

# 0004 — Build Article Detail Page and Related Articles

## Request

Add an article viewing page that displays the article details, shows similar articles at the bottom, and increments the article's view count whenever the page is opened.

## Goal

Let visitors read an article, discover related active articles, and record article views.

## Scope

- Add `GET /articles/{articleId}` using the existing layered architecture and Smarty templates.
- Display the article image, title, description, body, view count, and publication date (`created_at`).
- Display the article's categories.
- Increment the view count by one each time an active article detail page is opened, then display the updated count.
- Show up to three similar active articles at the bottom. Similarity is based on sharing at least one category with the current article; exclude the current article and order by publication date descending, then `id` descending.
- Add links to article detail pages from article cards on the homepage and category page.
- Return a 404 response when the article does not exist or is inactive.
- Add appropriate tests for article details, view increments, related article selection, and rendered output.

## Out of Scope

- Article creation or editing.
- Database schema changes.
- Commenting, ratings, or recommendations based on visitor behavior.

## Acceptance Criteria

- [x] `GET /articles/{articleId}` displays the requested active article's image, title, description, body, view count, publication date, and categories.
- [x] Every successful page open of an active article increases its view count by exactly one and displays the updated count.
- [x] Up to three active similar articles appear at the bottom, based on a shared category and excluding the current article.
- [x] Homepage and category article cards link to the corresponding article detail page.
- [x] Missing and inactive articles return 404.
- [x] Dynamic values are safely escaped in the rendered page.
- [x] Appropriate tests pass, along with `composer analyse` and `composer cs-check`.

## Implementation Plan

- Add the article detail route, controller, service, repository, DTOs, and Smarty template.
- Increment views atomically while retrieving an active article and related article data.
- Add links from homepage and category article cards.
- Add integration coverage using only the dedicated test database.
- Update architecture documentation and run the required test and analysis commands.

## Implementation Notes

Implemented article detail rendering, active shared-category recommendations, and atomic view increments on each successful GET. Added card links from the homepage and category page, integration coverage, and architecture documentation.

## Verification

- [x] `composer test`: 23 tests and 114 assertions passed against the dedicated test database.
- [x] `composer analyse`: no errors.
- [x] `composer cs-check`: no fixes required.

## Review

Task was approved by the user for completion on 2026-12-28.
