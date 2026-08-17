# I Spy Card Wedding Uploader

## Project Overview

This is an existing Laravel 13 wedding photo uploader and AI verification application.

The application allows wedding guests to upload photos as part of missions/challenges. Uploaded photos can be processed through an AI analysis workflow, and the frontend displays processing, verification, success, and failure states.

The project is already functional and should be treated as an existing application rather than a greenfield project.

---

# Technology

- Laravel 13
- PHP 8.4+
- Composer
- Blade
- JavaScript
- CSS
- Node.js / npm
- AI photo analysis
- n8n integration
- Database-backed photo analysis state

---

# Important Frontend Files

## Main guest experience

`resources/views/home.blade.php`

This is the primary guest-facing interface.

Important areas include:

- wedding experience UI
- photo upload
- mission interface
- mission scanner
- AI verification states
- success/failure states
- responsive/mobile behavior

Treat this file as an important existing reference.

Do not rewrite the entire Blade file for a localized UI change.

---

## Admin interface

`resources/views/admin-album.blade.php`

This contains the administration/album experience.

Preserve existing functionality when modifying the admin interface.

---

## Main stylesheet

`public/css/wedding-theme.css`

This contains important existing styling.

Before changing CSS:

- inspect existing selectors
- check responsive rules
- determine whether the selector is shared
- avoid broad global changes
- avoid changing unrelated components

---

# Important Backend Files

Relevant controllers include:

- `MissionController`
- `PhotoUploadController`
- `PhotoAiCallbackController`

Relevant processing includes:

- `AnalyzePhotoWithN8nJob`

Relevant models include:

- `Photo`
- `PhotoAiAnalysis`

Routes are defined in:

`routes/web.php`

Configuration is primarily under:

`config/`

---

# AI Photo Verification Flow

The important conceptual flow is:

Upload photo
→ create/process photo
→ AI analysis job
→ n8n / AI processing
→ callback
→ store analysis result
→ frontend polling
→ verification result
→ success or failure UI

When modifying this system, understand the complete flow before changing one component.

Do not assume the frontend is independent from the backend processing state.

---

# Mission Scanner

The mission scanner is an important existing feature.

The scanner displays changing verification status messages and progress while an uploaded image is being analyzed.

Examples of scanner status messages include:

- Analyzing scene...
- Reading body language...
- Cross-checking visual evidence...
- Finalizing verification...

The scanner transitions into the appropriate verification result state after processing.

The scanner is mobile-first.

A known design requirement is that changing scanner status text and progress must NOT cause the modal contents to shift horizontally on mobile devices.

When working on the scanner:

1. Inspect the existing implementation first.
2. Preserve the existing scanner flow.
3. Preserve success and failure behavior.
4. Preserve backend polling behavior.
5. Prefer a targeted CSS/JavaScript fix over rebuilding the scanner.
6. Test mobile behavior carefully.

---

# Verification Failure UI

The existing verification-failed popup is an important visual/layout reference.

When the mission scanner needs a similar modal structure, inspect the existing working failure popup before creating a new layout.

Do not duplicate a working layout unnecessarily.

---

# Mobile-First Requirement

The application is mobile-first.

Mobile behavior is a primary requirement, not an afterthought.

When modifying UI:

- check small screens first
- prevent horizontal overflow
- prevent modal content from shifting
- preserve touch-friendly controls
- preserve desktop behavior
- avoid unnecessary breakpoint changes

---

# AI / n8n Integration

The application includes AI-powered photo processing and an n8n integration.

Before changing AI processing:

- inspect the job
- inspect callback handling
- inspect database state
- inspect frontend polling
- understand how success/failure is determined

Do not modify only one side of the integration without checking the other side.

---

# Important Development Rules

This is an existing project.

Prefer:

- minimal changes
- existing architecture
- existing components
- existing styles
- existing services
- existing Laravel conventions

Avoid:

- unnecessary rewrites
- unnecessary packages
- broad dependency upgrades
- unrelated refactoring
- replacing working components
- changing database schema without a real requirement
- changing production behavior without testing

---

# Security

Never expose secrets.

`.env` contains environment-specific configuration and secrets and must remain local.

Do not place:

- API keys
- passwords
- tokens
- credentials

into source code.

Do not commit secrets.

---

# Development Workflow

For non-trivial changes:

1. Inspect the relevant code.
2. Explain the issue and proposed solution.
3. Make the smallest appropriate change.
4. Review the diff.
5. Run relevant checks/tests.
6. Verify mobile behavior when UI is involved.
7. Confirm unrelated functionality was not changed.

---

# Git

Git is used to track development changes.

Create a commit after a meaningful, verified change.

Before major changes, make sure the working tree is understood.

Do not silently discard existing user changes.

---

# Cursor / AI Guidance

The AI should treat this project as an existing production-oriented Laravel application.

Do not assume that a clean rewrite is better.

Do not modify files merely because they could be "cleaner."

The goal is to improve the requested functionality while preserving everything that already works.