# IMPLEMENTATION PLAN --- SIGMA

## Phase 0 --- Documentation

Create and review:

-   `SIGMA_Proposal.md`
-   `SIGMA_Project_Brief.md`
-   `SYSTEM_ARCHITECTURE.md`
-   `DATABASE_DESIGN.md`
-   `API_INTEGRATION.md`
-   `UI_UX_SPECIFICATION.md`

Do not start feature development until the architecture and data model
are accepted.

------------------------------------------------------------------------

# Phase 1 --- Laravel Foundation

Tasks:

1.  Create Laravel project.
2.  Configure `.env`.
3.  Configure MySQL.
4.  Install Tailwind.
5.  Install Alpine.js.
6.  Install chart library.
7.  Install Filament.
8.  Configure application timezone to `Asia/Jakarta`.
9.  Create base layout.
10. Create public route structure.
11. Create admin route structure.

Acceptance:

-   Laravel boots.
-   Database connection works.
-   `/` works.
-   `/admin` is reachable after Filament setup.

------------------------------------------------------------------------

# Phase 2 --- Database

Create migrations and models:

-   Region
-   Variant
-   DailyPrice
-   IphIndex
-   SyncLog

Seed four regions.

Acceptance:

-   migrations run cleanly;
-   foreign keys work;
-   unique indexes exist;
-   region seed data is correct.

------------------------------------------------------------------------

# Phase 3 --- SP2KP Master Variant Integration

Implement:

`Sp2kpService::fetchVariants()`

and synchronization logic.

Acceptance:

-   variants are retrieved from SP2KP;
-   variants are upserted;
-   no duplicates;
-   API failure is logged.

------------------------------------------------------------------------

# Phase 4 --- Historical Price Import

Create an artisan command, e.g.:

`php artisan sp2kp:sync --start=2025-01-01 --end=2025-12-31`

The command should:

1.  retrieve variants;
2.  iterate variants;
3.  request prices;
4.  upsert daily prices;
5.  log progress;
6.  record failures without losing successful records.

Acceptance:

-   historical data can be imported;
-   duplicate execution does not duplicate records.

------------------------------------------------------------------------

# Phase 5 --- Daily Scheduler

Implement:

`php artisan sp2kp:sync`

for incremental daily synchronization.

Schedule around 13:00 WIB on working days.

Add retry mechanism.

Acceptance:

-   scheduler is registered;
-   sync log is created;
-   latest data is detected;
-   duplicate data is prevented.

------------------------------------------------------------------------

# Phase 6 --- Price Analysis

Implement `PriceAnalysisService`.

Functions:

-   latest data date;
-   previous available date;
-   percentage change;
-   absolute percentage change;
-   top 3 volatility;
-   seven-day trend;
-   early warning status.

Acceptance:

-   calculations match expected examples;
-   missing values are not treated as zero;
-   weekends do not break comparison logic.

------------------------------------------------------------------------

# Phase 7 --- Public Dashboard

Build Blade dashboard.

Components:

-   header,
-   top 3 cards,
-   7-day chart,
-   IPH card,
-   IPH comparison,
-   early warning.

Acceptance:

-   public access without login;
-   responsive;
-   values come from database;
-   no direct SP2KP request from browser.

------------------------------------------------------------------------

# Phase 8 --- Daily Price Page

Build:

-   filters,
-   table,
-   pagination,
-   export.

Acceptance:

-   date filtering works;
-   variant filtering works;
-   CSV export works;
-   Excel export works.

------------------------------------------------------------------------

# Phase 9 --- Filament Admin

Create:

-   IPH resource;
-   Regions resource;
-   Variants resource;
-   Sync Logs resource.

Acceptance:

-   admin authentication works;
-   IPH CRUD works;
-   validation works;
-   sync logs are readable.

------------------------------------------------------------------------

# Phase 10 --- IPH Comparison

Implement:

-   latest IPH cards,
-   four-region chart,
-   ranking,
-   historical comparison.

Acceptance:

-   all four regions display correctly;
-   Kabupaten Mojokerto is primary;
-   previous-period comparison works.

------------------------------------------------------------------------

# Phase 11 --- Reports

Implement report/download page.

Formats:

-   CSV
-   Excel

Acceptance:

-   selected date range is respected;
-   selected variant is respected;
-   exported values match database.

------------------------------------------------------------------------

# Phase 12 --- Testing

Test:

### API

-   success
-   empty response
-   HTTP failure
-   invalid response
-   timeout
-   rate limit

### Database

-   duplicate prevention
-   foreign keys
-   null handling

### Dashboard

-   latest data
-   missing data
-   no IPH
-   no price data

### Scheduler

-   successful sync
-   retry
-   partial failure

### Admin

-   authentication
-   validation
-   CRUD

### Responsive

-   desktop
-   tablet
-   mobile

------------------------------------------------------------------------

# Phase 13 --- Deployment

Prepare:

-   production `.env`
-   database
-   web server
-   cron for Laravel scheduler
-   queue worker if used
-   storage permissions
-   cache/config optimization

Verify:

-   HTTPS
-   admin authentication
-   scheduler execution
-   database backups
-   logs

------------------------------------------------------------------------

# AI Coding Agent Workflow

Antigravity should work phase-by-phase.

For every phase:

1.  Read the relevant documentation.
2.  Inspect current repository.
3.  State planned changes.
4.  Implement only the requested phase.
5.  Run tests/checks.
6.  Report changed files.
7.  Report remaining risks.
8.  Do not silently modify unrelated architecture.

Do not ask the agent to implement the entire project in one prompt.
