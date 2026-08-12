# UI/UX SPECIFICATION --- SIGMA

## 1. Visual Direction

SIGMA should look like a modern government data-monitoring application.

Keywords:

-   professional
-   clean
-   data-centric
-   credible
-   accessible
-   modern
-   not overly decorative

Use a restrained color system and strong information hierarchy.

Do not make every section heavily colored.

------------------------------------------------------------------------

# 2. Layout

Desktop:

``` text
┌─────────────────────────────────────────────────────┐
│ SIGMA                              Update 10:15 WIB  │
├───────────────┬─────────────────────────────────────┤
│ Sidebar       │ Main Content                        │
│               │                                     │
│ Dashboard     │ Dashboard                           │
│ Harga Harian  │                                     │
│ Indeks        │ Cards / Charts / Tables             │
│ Peta          │                                     │
│ Peringatan    │                                     │
│ Laporan       │                                     │
│ Tentang       │                                     │
└───────────────┴─────────────────────────────────────┘
```

Mobile should collapse the sidebar into a drawer/menu.

------------------------------------------------------------------------

# 3. Dashboard Header

Show:

-   SIGMA
-   Sistem Informasi Gejolak Monitoring Harga
-   Kabupaten Mojokerto
-   latest data date
-   last successful sync timestamp

Example:

`Data terakhir: 11 Agustus 2026`

`Sinkronisasi: 10:16 WIB`

------------------------------------------------------------------------

# 4. Top 3 Volatility Cards

Three cards in one responsive row on desktop.

Each card:

-   ranking number,
-   variant name,
-   latest price,
-   unit,
-   percentage change,
-   delta price,
-   previous price,
-   up/down indicator.

Visual priority should favor the percentage change.

------------------------------------------------------------------------

# 5. 7-Day Price Chart

Title:

`Perkembangan Harga 7 Hari Terakhir`

Use line chart.

Default series:

Top 3 variants based on latest available date.

Show:

-   date,
-   price,
-   unit,
-   tooltip.

Avoid clutter.

------------------------------------------------------------------------

# 6. IPH Section

Primary card:

`IPH Kabupaten Mojokerto`

Show:

-   latest IPH,
-   previous IPH,
-   percentage change,
-   trend indicator.

Secondary comparison chart:

`Perbandingan IPH 4 Wilayah`

Series:

-   Kabupaten Sidoarjo
-   Kabupaten Mojokerto
-   Kabupaten Jombang
-   Kota Mojokerto

Kabupaten Mojokerto should have visual emphasis.

------------------------------------------------------------------------

# 7. Early Warning

Show a compact list or table:

  Komoditas                Perubahan Status
  ---------------------- ----------- ---------
  Cabai Merah Keriting        +2.10% Siaga
  Bawang Merah                -1.20% Waspada
  Beras Medium                +0.03% Aman

Status colors should be consistent and accessible.

Do not rely on color alone; include text and/or icons.

------------------------------------------------------------------------

# 8. Harga Harian Page

Controls:

-   date range picker,
-   variant selector,
-   search.

Table:

-   date,
-   variant,
-   price,
-   unit,
-   change if available.

Actions:

-   filter,
-   reset,
-   export CSV,
-   export Excel.

------------------------------------------------------------------------

# 9. IPH Page

Sections:

1.  IPH Kabupaten Mojokerto
2.  Comparison cards
3.  Trend chart
4.  Ranking
5.  Historical table

Filters:

-   period,
-   region.

------------------------------------------------------------------------

# 10. Reports

Report page should provide:

-   date range,
-   variant,
-   export format.

Exports:

-   CSV
-   Excel

Do not require public login.

------------------------------------------------------------------------

# 11. Accessibility

-   sufficient contrast,
-   keyboard-friendly controls,
-   labels on form fields,
-   semantic HTML,
-   responsive tables,
-   charts accompanied by readable values where appropriate.

------------------------------------------------------------------------

# 12. Responsive

Breakpoints should support:

-   desktop,
-   tablet,
-   mobile.

On mobile:

-   cards stack vertically,
-   charts remain horizontally scrollable where necessary,
-   tables provide responsive scrolling,
-   sidebar becomes a drawer.

------------------------------------------------------------------------

# 13. Loading and Empty States

Every dynamic section should have:

-   loading state,
-   empty state,
-   error state.

Example:

`Data belum tersedia untuk periode ini.`

Never show a blank screen.

------------------------------------------------------------------------

# 14. Trust / Data Freshness

Public dashboard should clearly indicate:

-   source: SP2KP,
-   latest data date,
-   last successful synchronization.

This prevents users from interpreting the dashboard as live streaming
data.
