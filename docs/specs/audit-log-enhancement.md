## Problem Statement

Sistem SIAKAD membutuhkan pencatatan log (audit log) yang rapi, mudah dilacak, dan informatif untuk berbagai aktivitas pengguna, seperti mencatat perkembangan fisik santri (secara bulk), prestasi, serta pelanggaran. Saat ini, pemanggilan log mungkin belum standar, tipe aksi masih berupa string hardcode yang rawan typo, dan deskripsi log di antarmuka kurang informatif karena tidak memanfaatkan metadata dinamis secara maksimal.

## Solution

Menggunakan paket `spatie/laravel-activitylog`, sistem akan diperkuat dengan:
1. **PHP Enum (`AuditAction`)** untuk membakukan tipe-tipe aksi (Create, Update, Delete, Bulk).
2. **Global Helper (`auditLog`)** untuk menyederhanakan pemanggilan pencatatan log dari berbagai controller/service.
3. **Struktur Properties Terstandarisasi** untuk menyimpan metadata esensial (seperti jumlah data bulk, bulan, tahun) alih-alih merangkai string deskripsi statis di database.
4. **Blade Component (`<x-audit-description>`)** untuk merender kalimat log yang dinamis dan human-readable berdasarkan properties log di level *view*.

## User Stories

1. As an admin, I want all critical actions (create/update/delete) in the system to be logged, so that I can trace back who did what and when.
2. As a developer, I want to use a predefined Enum for action types, so that I don't introduce typos or inconsistent action names in the codebase.
3. As a developer, I want to use a simple helper function to log activities, so that I can quickly implement logging across various modules without repeating boilerplate code.
4. As an admin, when viewing the audit log for a bulk physical development update, I want to see a summary like "Mencatat perkembangan 8 anak pada bulan Mei, tahun 2028", so that I understand the scale of the action without parsing massive JSON data.
5. As an admin, when viewing the audit log for an achievement entry, I want to see a dynamic description detailing the achievement name, so that I get exact context.
6. As an admin, when viewing the audit log for a violation, I want to see a dynamic description of the violation, so that I can monitor disciplinary actions easily.
7. As a system, I want to store raw metadata in the log properties, so that the presentation layer can safely re-format the human-readable text later if business language changes.

## Implementation Decisions

- **Enum Module**: Create `app/Enums/AuditAction.php` as a native PHP Enum containing cases like `CREATE`, `UPDATE`, `DELETE`, `BULK_CREATE`, `BULK_UPDATE`.
- **Helper Module**: Create `app/Helpers/audit_helper.php` containing the `auditLog` function. Register this file in `composer.json` under the `autoload.files` array.
- **Helper Interface**: 
  `function auditLog(?Model $model, AuditAction $action, string $description, array $properties = [])`
- **Properties Schema**: All `properties` passed to the log must include a `module` key (e.g., `perkembangan_fisik_bulk`, `prestasi_create`, `pelanggaran_santri_delete`) which dictates the view rendering logic.
- **View Component**: Create `resources/views/components/audit-description.blade.php`. This component will use a `switch` statement on `$log->properties['module']` to interpolate variables into human-readable strings.
- **Modules Affected**:
  - Perkembangan Fisik Service/Controller (Bulk insert/update logic).
  - Prestasi Service/Controller.
  - Pelanggaran Guru & Santri Service/Controller.

## Testing Decisions

- Good tests for this feature will verify that the correct `Activity` records are written to the database with the expected `event`, `description`, and `properties` JSON payload when specific business actions occur.
- **Modules Tested**: Feature tests for Perkembangan Fisik, Prestasi, and Pelanggaran endpoints.
- **Seams**: The primary testing seam is checking the database state for the `Activity` model after simulating an HTTP request or calling a Service class. We can use `$this->assertDatabaseHas('activity_log', [...])` to verify the JSON structure.

## Out of Scope

- Building the complete UI dashboard for the Audit Log (only the generic dynamic description component is built here).
- Archiving or automatically deleting old logs.
- Adding logging to modules other than Perkembangan Fisik, Prestasi, and Pelanggaran (can be added later using the same helper).

## Further Notes

- The `spatie/laravel-activitylog` package must be installed and configured prior to implementing this spec.
- Run `composer dump-autoload` after adding the new helper file.
