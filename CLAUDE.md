# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project

WebGIS for managing the Cái Sao water supply network (Long Xuyên, An Giang). It is a Yii2 Basic app on PHP 8.1+ with PostgreSQL/PostGIS and GeoServer, served by XAMPP on Windows. The UI and most code comments are in Vietnamese.

This codebase was cloned from the **Hồ Cốc** project (`capnuoc_hocau`). Many names still reflect that origin:
- The CRUD namespace is `hocau`.
- The `hocau.php` map view still exists.
- The default map center is in the Hồ Cốc area.
- The GIS data in the `capnuoc_caisao` GeoServer workspace is still largely Hồ Cốc data.

Do not assume a `hocau` name means "unused".

## Running / verifying

- PHP binary: `/c/xampp/php/php`. Lint a file with `/c/xampp/php/php -l <file>`.
- App URL (pretty URLs, no index.php): `http://localhost/capnuoc_caisao/web/<module>/<controller>/<action>`. The Cái Sao map is `quanly/map/cai-sao`.
- `config/db.php` is gitignored and missing locally, so the full app fails to boot here. To exercise a controller action without a DB, build a minimal `yii\web\Application`:
  - Require `vendor/autoload.php` and `vendor/yiisoft/yii2/Yii.php`.
  - Set `basePath` to the repo, add a `FileCache`, set a `request.cookieValidationKey`, and register the `quanly` module.
  - Instantiate the controller and call `actionX()` directly. Put the script and its `runtimePath` in a scratch directory, not the repo.
- Map views contain large inline `<script>` blocks. To syntax-check one, extract the block, replace `<?= … ?>` with `null`, and run `node --check`.
- The Codeception tests under `tests/` are the stock Yii template (About/Contact/Login) and do not cover this app.
- DB dumps live in `dbbackup/` (pg_restore format).

## Architecture

- **Module `quanly`** (`modules/quanly/`) holds all business code:
  - `controllers/hocau/*`: CRUD for network features such as pipes (ống truyền dẫn/phân phối/dân sinh), valves (van), meters (đồng hồ), joints, chambers, incidents (sự cố), plants and survey markers. Each controller extends `base/QuanlyBaseController`, which extends `hcmgis\user\controllers\BaseController` and gives RBAC from the private `hcmgis/user` package.
  - `controllers/danhmuc/*`: lookup tables (`Dm*` models), built on `DanhmucBase*`.
  - `components/*Excel.php`: report exporters that use PhpSpreadsheet.
  - `NhatKyController`: operation logs. Its `api-san-luong` action is whitelisted for the SCADA gateway IP.
- **Models** map 1:1 to PostGIS tables named `network_*`. `QuanlyBaseModel::beforeSave` fills `status`, `created_*`/`updated_*` and converts masked dates. Its `afterSave` rebuilds `geom` from the `lat`/`long` columns with `ST_MakePoint`, so editing coordinates in a form moves the feature.
- **Access control** is global in `config/web.php` (`as beforeRequest`). Everything requires login except `quanly/map/*`, which is public, and the SCADA IP rule. A new map or JSON endpoint in `MapController` is therefore public.
- **Layouts**: `modules/layouts/main.php` serves admin pages. The map pages (`MapController`) set `layout = false` and are standalone HTML pages that use Leaflet from `app\widgets\maps`, Bootstrap 5 from CDN and Chart.js.

### Map page (`modules/quanly/views/map/caisao.php`)

This single file holds the PHP layer list plus all of the map's JS.
- **WMS layers** are declared in the PHP `$layerGroups` array as id, layer, label, checked and z. Optional `raster`/`opacity` flags mark image layers: these get an opacity slider, are left out of WFS download, and show a dedicated popup (`GRAY_INDEX`, salinity ‰). The GeoServer workspace is `capnuoc_caisao` at `http://103.77.166.55:8080/geoserver`.
- **Click info** sends one WMS `GetFeatureInfo` request per active layer and merges the results. This is deliberate: one GeoServer layer whose feature type has a stale schema (for example `column "OBJECTID" does not exist` after a table changes) would otherwise break popups for every layer. The fix for such a layer is "Reload feature type" in the GeoServer admin, not a code change.
- `DET_LINKS` maps each layer to its CRUD `view` page. `FILTER_CFG` maps each layer to a CQL filter field and lookup options passed from the controller.
- `MAX_ZOOM` (25) caps the zoom level. Basemaps set `maxNativeZoom` and are stretched beyond it.
- **Two realtime overlays share one marker, tooltip, side panel and chart UI.** Both return the same JSON shape, `{ten_tram, lat, lng, last_update, channels: {field: {label, unit, group, value, channel_id}}}`.
  1. **SCADA**: `web/iot_api.php` is a standalone script outside Yii, protected by a key. It reads `runtime/iot_realtime.json`, which the SCADA gateway pushes, and proxies history to a Python service on `192.168.31.6`.
  2. **Smart water meters (donghonuocthongminh.vn)**: `MapController::actionDhnLatest` and `actionDhnHistory` act as a server-side proxy. The login token is cached in `Yii::$app->cache` and re-acquired on a 401, and responses are cached for 5 minutes. Channel ids look like `dhn|<customer_uuid>|<field>`, and `loadChart()` routes on that prefix. The data is hourly; API timestamps are UTC, while the `start_date`/`end_date` query parameters are local dates.
  - The list of meters, their credentials and their map coordinates live in `config/donghonuoc.php`. The map reads coordinates from the config, not the API. They were copied from the API's `/customers/{id}` (latitude/longitude); some other customers on that account have junk values like 1,2.
