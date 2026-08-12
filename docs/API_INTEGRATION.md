# API INTEGRATION --- SIGMA

## 1. SP2KP Master Variant

### Endpoint

`GET https://api-sp2kp.kemendag.go.id/master/api/variant`

### Query Parameters

-   `take=9999`
-   `tipe_komoditas_id=1`
-   `is_public=true`
-   `sort=[{"selector":"nama","desc":false}]`

### Purpose

Retrieve the current SP2KP variant master.

### Mapping

At minimum store:

-   `id` → `sp2kp_variant_id`
-   `nama` → `nama`
-   `kode` → `kode`
-   `komoditas.nama` → `komoditas`
-   `satuan.display` → `satuan`
-   `is_public`
-   `is_active`

Do not hard-code variant IDs as the primary source.

------------------------------------------------------------------------

# 2. Daily Price Endpoint

### Endpoint

`POST https://api-sp2kp.kemendag.go.id/report/api/average-price/export-variant-daily-json`

### Request

Multipart form data:

-   `start_date`
-   `end_date`
-   `level=3`
-   `variant_id`
-   `kode_provinsi=35`
-   `kode_kab_kota=3516`
-   `skip_sat_sun=true`
-   `tipe_komoditas=undefined`

### Meaning

This endpoint is the primary source for Kabupaten Mojokerto daily
prices.

------------------------------------------------------------------------

## 3. Response Handling

Expected successful response:

``` json
{
  "status": "success",
  "message": "Success retrieving record",
  "data": [
    {
      "daftarHarga": [
        {
          "date": "2025-01-02",
          "harga": 26000
        }
      ],
      "kode": "422",
      "wilayah": "Pasar Raya Mojosari"
    }
  ]
}
```

The service must:

1.  Verify HTTP status.
2.  Parse JSON.
3.  Verify `status=success`.
4.  Handle `data=null`.
5.  Iterate `data`.
6.  Iterate `daftarHarga`.
7.  Store `date` and `harga`.

If multiple regions are ever returned, the service must not silently
merge them incorrectly. The expected MVP scope is Kabupaten Mojokerto.

------------------------------------------------------------------------

# 4. Comparison Price Endpoint

### Endpoint

`POST https://api-sp2kp.kemendag.go.id/report/api/average-price/generate-perbandingan-harga`

### Known request

-   `tanggal`
-   `tanggal_pembanding`
-   `kode_provinsi=35`

### Important

This endpoint does not expose `kode_kab_kota` in the request observed
during development.

Therefore:

-   do not use it as the authoritative Kabupaten Mojokerto price source;
-   it may be used for province-level cross-checking later.

------------------------------------------------------------------------

# 5. HTTP Client Rules

Implement SP2KP requests through a dedicated service.

Do not put API requests inside controllers or Blade.

The service should have:

-   timeout,
-   retry strategy,
-   response validation,
-   structured logging,
-   exception handling.

Do not expose raw API responses to public users.

------------------------------------------------------------------------

# 6. Sync Strategy

The scheduler should synchronize:

1.  Master variants.
2.  Daily prices for the latest missing/target date range.

Avoid requesting the entire historical year every day.

For normal daily sync:

-   identify latest local price date;
-   request the missing date range;
-   upsert returned records.

For an initial import:

-   support a configurable date range, e.g. 2025-01-01 to current date.

------------------------------------------------------------------------

# 7. Rate Limit

The SP2KP API response observed a rate limit of approximately 100
requests per window.

The application must avoid unnecessary repeated requests.

Use:

-   one request per variant for a date range during initial import;
-   incremental requests for normal sync;
-   retry with backoff only when necessary.

------------------------------------------------------------------------

# 8. Data Freshness

The system should track:

-   latest date available in local database,
-   latest successful sync time,
-   whether today's expected data is available.

Dashboard should show:

`Update terakhir: <timestamp>`

and:

`Tanggal data: <latest data date>`

------------------------------------------------------------------------

# 9. Error Categories

Classify failures as:

-   HTTP error
-   API response error
-   invalid JSON
-   empty data
-   timeout
-   rate limit
-   application/database error

All failures should be recorded in `sync_logs`.

------------------------------------------------------------------------

# 10. No Direct Browser-to-SP2KP Calls

Public browsers must not call SP2KP directly.

Correct:

`Browser → Laravel → Database`

Incorrect:

`Browser → SP2KP`

This protects the application from API instability, exposes less
implementation detail, and allows consistent historical data.
