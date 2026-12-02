# Program import (tours / activities / trekking + images)

`tours-data.md` (repo root) is the **single source of truth** for all 77 programs
(62 tours, 12 activities, 3 treks). Seeders are thin wrappers around the importer.

## Commands

```powershell
php artisan db:seed --class=ProgramSeeder            # or TourSeeder / ActivitySeeder / TrekkingSeeder
php artisan programs:import                          # dry-run (default): no writes
php artisan programs:import --apply [--section=tour|activity|trekking] [--slug=...]
php artisan programs:import --apply --only-missing-media
php artisan programs:import --apply --replace-seed-media   # replace importer media only
php artisan programs:import --apply --update-content       # let source overwrite content fields
php artisan programs:import-rollback {run-id} [--apply]
```

Run reports / rollback manifests: `storage/app/program-import/reports/run-{id}.json`
(deleting them makes rollback impossible).

## Code

- `app/Console/Commands/ImportProgramsCommand.php`, `RollbackProgramImportCommand.php`
- `app/Services/ProgramImport/` — `ToursDataParser`, `ProgramImporter`, `ProgramMediaImporter`,
  `ProgramImportReporter`, `ProgramImportRollbackService`
- `app/Data/ProgramImport/` — DTOs. Tests: `tests/Feature/ProgramImport/` (sqlite in-memory).

## Rules

- Records matched by unique `slug`. By default only **empty** columns are filled.
  Never touched: `base_price`, `booked_count`, `rating`, `reviews_count`, flags.
- Slug miss + similar title → reported as conflict, never merged.
- Itinerary: day descriptions are only added where missing; titles never changed.
- Media attached only if match confidence ≥ 0.80, file is WebP inside `public/`, and SHA-256 matches.
  Duplicates are skipped; manual uploads are never replaced.
- Image custom props: `alt`, `title`, `caption`, `description` (used by Blade) + internal
  `source_*`, `managed_by`, `replacement_recommended`, `source_warning`.

## Schema notes

- Separate tables + category tables: `tours`, `activities`, `trekking`. `locations` is shared.
- `Tour.highlights` = JSON string (no cast); Activity/Trekking cast to array.
- `trekking.difficulty_level` is required; the importer defaults to `Moderate` for new rows.
- Trekking has no registered `cover` collection but the project uses one anyway (works).
- Media: Spatie, `public` disk, conversions `thumb` 150×150 and `slider` 1200×800.

## Images

- Source images: `public/assets/images/programs/<Category>/<Program>/` (cover + gallery WebP).
- State (2026-07-12): **61/77** programs had cover + gallery (122 media rows). Since commit `44f5951`
  `tours-data.md` has images for all 77; `ToursDataParserTest` still expects 61 and fails (update the test).
- **16 have no image** (13 day trips, 2 combined tours, 1 Spain & Morocco). Candidate photos exist
  in the old LMT project (`assets/images/lmt/`) but need preparation.
- Flagged for replacement: watermarked images (Chefchaouen ×2, camel caravan, quad-biking cover),
  promo collage (12-day Tangier), Agadir & Essaouira cover shows Aït Benhaddou.
- ~27 programs carry at least one image under 800 px.
- Old Local Morocco Tours brand text in DB overviews needs an `--update-content` run to clean.
- Raw audit CSVs (matching plan/results, media audit) + image-copy rollback script: `docs/image-processing/`.
- Old `tours-data.backup-*.md` files were removed 2026-12-01; restore from git history if ever needed.
