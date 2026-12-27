---
title: "[Short task title]"
id: "0001"
status: pending
created: YYYY-MM-DD
---

# 0001 — [Short task title]

Task IDs use four digits, start at `0001`, and increase sequentially. Prefix each task filename with its ID, for example `0001-short-task-title.md`. Assign the next number after the highest existing task ID across all status folders; never reuse an ID.

## Request

[Record the user's requested outcome.] 

## Goal

[Describe the result this task should deliver.] 

## Scope

- [List the changes included in this task.]

## Out of Scope

- [List related work that is not included, if needed.]

## Acceptance Criteria

- [ ] [State a concrete, reviewable condition.]

## Implementation Plan

- [Add the agreed steps after the user reviews the task and says to proceed.]

## Implementation Notes

[Summarize what changed after implementation.] 

## Verification

- [ ] [Record checks that were run and their results.]

## Review

[Move the task to `tasks/review/` when implementation is ready. Move it to `tasks/completed/` only after the user approves completion.]

## Status Workflow

1. Create a task file in `tasks/pending/` and wait for the user to review it.
2. After the user says to proceed, move the task file to `tasks/in_progress/` and implement the approved scope.
3. When implementation and required checks are complete, record the results and move the task file to `tasks/review/`.
4. After the user approves the result, move the task file to `tasks/completed/` and set `status: completed`.
