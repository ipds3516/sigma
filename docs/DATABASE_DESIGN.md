# DATABASE DESIGN --- SIGMA

## 1. Database

Recommended database: MySQL.

All tables use Laravel migrations.

------------------------------------------------------------------------

## 2. Entity Relationship

``` text
regions
   |
   +------ daily_prices ------ variants

regions
   |
   +------ iph_indices

users
   |
   +------ iph_indices.created_by

sync_logs
```

------------------------------------------------------------------------

## 3. regions

Stores the four IPH comparison regions and the primary monitoring
region.

Fields:

  Field           Type           Notes
  --------------- -------------- ------------------------------
  id              bigint         PK
  kode_provinsi   varchar(10)    `35`
  kode_kab_kota   varchar(10)    e.g. `3516`
  nama            varchar(150)   region name
  is_primary      boolean        true only for Kab. Mojokerto
  created_at      timestamp      
  updated_at      timestamp      

Seed:

  kode_kab_kota   nama                  is_primary
  --------------- --------------------- ------------
  3515            Kabupaten Sidoarjo    false
  3516            Kabupaten Mojokerto   true
  3517            Kabupaten Jombang     false
  3576            Kota Mojokerto        false

Unique index:

`kode_provinsi + kode_kab_kota`

------------------------------------------------------------------------

## 4. variants

Stores SP2KP master variants.

Fields:

  Field              Type                    Notes
  ------------------ ----------------------- --------------------
  id                 bigint                  PK
  sp2kp_variant_id   bigint                  unique external ID
  nama               varchar(255)            variant name
  kode               varchar(50) nullable    SP2KP code
  komoditas          varchar(255) nullable   commodity group
  satuan             varchar(50) nullable    kg, lt, etc.
  is_public          boolean                 SP2KP public flag
  is_active          boolean                 SP2KP active flag
  created_at         timestamp               
  updated_at         timestamp               

Unique index:

`sp2kp_variant_id`

------------------------------------------------------------------------

## 5. daily_prices

Stores historical daily prices.

Fields:

  Field        Type                     Notes
  ------------ ------------------------ ----------------
  id           bigint                   PK
  variant_id   bigint                   FK variants.id
  region_id    bigint                   FK regions.id
  tanggal      date                     data date
  harga        decimal(15,2) nullable   price
  source       varchar(50)              `SP2KP`
  created_at   timestamp                
  updated_at   timestamp                

Unique index:

`variant_id + region_id + tanggal`

Indexes:

-   `tanggal`
-   `region_id + tanggal`
-   `variant_id + tanggal`

For MVP, only region `3516` is populated by the SP2KP price sync.

------------------------------------------------------------------------

## 6. iph_indices

Stores manually managed IPH.

Fields:

  Field           Type                   Notes
  --------------- ---------------------- ---------------------------
  id              bigint                 PK
  region_id       bigint                 FK regions.id
  periode_mulai   date                   period start
  periode_akhir   date                   period end
  minggu          varchar(50) nullable   week label
  nilai_iph       decimal(10,4)          IPH
  status          varchar(30) nullable   derived/configured status
  keterangan      text nullable          admin notes
  created_by      bigint nullable        FK users.id
  created_at      timestamp              
  updated_at      timestamp              

Recommended unique constraint:

`region_id + periode_mulai + periode_akhir`

The application should calculate percentage change against the previous
available period when possible.

------------------------------------------------------------------------

## 7. sync_logs

Fields:

  Field           Type
  --------------- --------------------
  id              bigint
  tanggal         date
  status          varchar(30)
  total_variant   integer
  total_data      integer
  started_at      timestamp
  finished_at     timestamp nullable
  error_message   text nullable
  created_at      timestamp
  updated_at      timestamp

Recommended statuses:

-   running
-   success
-   partial
-   failed

------------------------------------------------------------------------

## 8. Relationships

### Region

`Region hasMany DailyPrice`

`Region hasMany IphIndex`

### Variant

`Variant hasMany DailyPrice`

### DailyPrice

`DailyPrice belongsTo Variant`

`DailyPrice belongsTo Region`

### IphIndex

`IphIndex belongsTo Region`

`IphIndex belongsTo User as creator`

------------------------------------------------------------------------

## 9. Business Rules

1.  `3516` is the primary region.
2.  Price data is only for `3516` in MVP.
3.  IPH data supports all four regions.
4.  Never use zero to represent missing price data.
5.  Duplicate price records for the same variant, region, and date are
    prohibited.
6.  Historical data must not be deleted during synchronization.
