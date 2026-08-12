# SYSTEM ARCHITECTURE --- SIGMA

## 1. Architecture Overview

SIGMA menggunakan arsitektur monolithic Laravel dengan pemisahan yang
jelas antara public application, admin panel, business logic, data
layer, dan external API integration.

``` text
Public User
    |
    v
Laravel Routes
    |
    v
Controllers
    |
    v
Services
    |
    v
Models / Database
    |
    +---- daily_prices
    +---- variants
    +---- regions
    +---- iph_indices
    +---- sync_logs

Admin
    |
    v
Filament
    |
    v
Models / Database

Scheduled Sync
    |
    v
Laravel Scheduler
    |
    v
Sync Command
    |
    v
Sp2kpService
    |
    v
SP2KP API
```

## 2. Main Components

### Public Application

Laravel Blade renders public pages. Alpine.js handles lightweight
interaction. ApexCharts or Chart.js renders data visualization.

### Admin Application

Filament handles authentication, CRUD, filters, and administration.

### Application Services

Business logic must be placed in services rather than controllers.

Required services:

-   `Sp2kpService`
-   `PriceAnalysisService`
-   `IphService`
-   optionally `ReportService`

### Data Layer

MySQL stores normalized master data, historical prices, IPH, and
synchronization logs.

### External Integration

`Sp2kpService` is the only application layer responsible for
communicating with SP2KP.

------------------------------------------------------------------------

## 3. Data Flow --- Price

``` text
SP2KP Master Variant
        |
        v
Sync Variant
        |
        v
variants table

SP2KP Daily Price
        |
        v
Sync Daily Prices
        |
        v
daily_prices
        |
        v
PriceAnalysisService
        |
        +---- Top 3 volatility
        +---- 7-day trend
        +---- Early warning
        |
        v
Public Dashboard
```

## 4. Data Flow --- IPH

``` text
Administrator
    |
    v
Filament IPH Resource
    |
    v
iph_indices
    |
    v
IphService
    |
    +---- latest IPH
    +---- historical trend
    +---- 4-region comparison
    +---- ranking
    |
    v
Public Dashboard
```

## 5. Scheduler

Target synchronization is around 13:00 WIB on working days.

Because SP2KP publication times vary, the scheduler supports cascading retries:

-   13:00 --- primary sync
-   13:15 --- retry if latest expected data is unavailable
-   13:30 --- final retry

The scheduler should not blindly overwrite existing data. Use idempotent
upsert logic.

## 6. Idempotency

The same SP2KP data may be requested more than once.

Database uniqueness:

`variant_id + region_id + tanggal`

Syncing the same date again must update the existing record rather than
create duplicates.

## 7. Failure Handling

If SP2KP fails:

1.  Log the failure.
2.  Keep existing historical data.
3.  Do not truncate tables.
4.  Mark sync status as `failed` or `partial`.
5.  Retry according to scheduler.
6.  Public dashboard continues to show the latest successfully
    synchronized data.

## 8. Security

-   Public routes do not require authentication.
-   Admin routes require Filament authentication.
-   CSRF protection remains enabled.
-   Credentials must use environment variables.
-   Never expose database credentials or API secrets to Blade.
-   Validate all admin input.

## 9. Deployment Principle

The application should run as a standard Laravel deployment.

Required operational processes:

-   web server / PHP-FPM,
-   database,
-   scheduler via cron,
-   queue worker only if queue is introduced.

The first MVP should avoid unnecessary infrastructure complexity.
