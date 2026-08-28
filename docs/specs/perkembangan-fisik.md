---
labels: ready-for-agent
---

# Spec: Pencatatan Perkembangan Fisik Santri

## Problem Statement

Saat ini tidak ada cara yang sistematis bagi staf atau admin untuk melacak dan memantau perkembangan fisik (seperti tinggi badan, berat badan, dan status gizi) para santri dari waktu ke waktu. Tidak adanya sistem pencatatan yang terpusat menyebabkan sulitnya melakukan pemantauan kesehatan berkala yang penting untuk memastikan tumbuh kembang santri yang optimal selama berada di pondok pesantren.

## Solution

Sistem pencatatan "Perkembangan Fisik" yang memungkinkan admin untuk mencatat secara masal (bulk save) tinggi dan berat badan santri berdasarkan kelas, bulan, dan tahun tertentu. Sistem akan secara otomatis menghitung BMI (Body Mass Index) dan menentukan Status Gizi santri (Kurus, Normal, Overweight, Obesitas) secara langsung di antarmuka pengguna sebelum disimpan. Data ini dapat ditinjau kapan saja melalui antarmuka khusus yang mendukung penyaringan berdasarkan waktu (bulan dan tahun) dengan navigasi yang responsif.

## User Stories

1. As an admin, I want to view a list of all classes, so that I can select a specific class to record or view their physical development data.
2. As an admin, I want to see the homeroom teacher (wali kelas) and the total number of students for each class in the class list, so that I can quickly identify the class context.
3. As an admin, I want to navigate to a read-only view of a class's physical development, so that I can audit or check historical data without risking accidental modifications.
4. As an admin, I want to filter the physical development data by year using a dropdown or next/previous buttons (spanning +/- 3 years), so that I can easily navigate across different academic years.
5. As an admin, I want to filter the physical development data by month using a tabbed interface (January - December), so that I can quickly switch between monthly records.
6. As an admin, I want to navigate to a recording view (Catat) for a specific class, so that I can input new physical measurements for all students in that class.
7. As an admin, I want the system to calculate the BMI and nutritional status (Status Gizi) live on the screen as I type in the height and weight, so that I get immediate feedback before saving.
8. As an admin, I want to save all students' measurements for a specific class, month, and year in one bulk action, so that I don't have to save each student individually.
9. As an admin, I want the bulk save action to safely update existing records (Upsert) if data for that month and year already exists, so that I can correct mistakes without creating duplicate entries.
10. As an admin, I want the year and month filters to persist in the URL, so that my filter context is not lost if I refresh the page or share the link.
11. As an admin, I want to search for a specific student by name or NIS within the physical development table, so that I can quickly find their specific record within a large class.

## Implementation Decisions

- **Architecture**: The UI will be built using Livewire components. Frontend interactivity (like live BMI calculation and Tabs) will rely on Alpine.js to ensure a snappy user experience without unnecessary network requests on every keystroke.
- **Routing Strategy**: Split into separate routes for different contexts:
  - Index view for listing all classes.
  - Read-only view for a selected class.
  - Record/Edit view for bulk saving a selected class.
- **Schema Changes**:
  - Introduction of a `perkembangan_fisik` table with foreign keys to `santri` (`santri_id`) and relevant temporal columns (`bulan`, `tahun`).
  - Columns for measurements: `tinggi_badan` (decimal), `berat_badan` (decimal), `bmi` (decimal), `status_gizi` (Enum: Kurus, Normal, Overweight, Obesitas).
- **Data Integrity**: 
  - The bulk save implementation will utilize an Upsert pattern matching on `santri_id`, `bulan`, and `tahun` to enforce data uniqueness per student per month.
- **Business Logic**: 
  - Standard WHO BMI thresholds will be used for `status_gizi` classification (< 18.5: Kurus, 18.5-24.9: Normal, 25-29.9: Overweight, >= 30: Obesitas).
- **State Management**:
  - Filter parameters (Month, Year, Search) will utilize Livewire's URL history state attributes (`#[Url]`) to maintain state across reloads.

## Testing Decisions

- **Good Tests**: Tests should verify the external behavior of the bulk save and calculation logic. They should ensure that an admin can successfully record data, that BMI is calculated correctly upon saving (as a backend verification of the frontend calculation), and that duplicate data is prevented.
- **Modules Tested**: 
  - The highest seam available is the Livewire component boundary. Testing will target the `CatatFisik` and `LihatFisik` Livewire components by simulating user interactions (filtering, inputting data, submitting) and asserting the correct database state.
- **Prior Art**: 
  - Existing Livewire component tests in the codebase will serve as templates for asserting component state and database changes.

## Out of Scope

- Implementing custom BMI percentile charts specifically for children/adolescents (standard adult WHO BMI will be used for simplicity).
- Adding complex graphing or reporting dashboards for school-wide physical development trends.
- Allowing students or parents to view this data directly (restricted to Admin only for now).
- Recording additional physical metrics beyond height and weight (e.g., blood pressure, vision).

## Further Notes

- The UI design for the physical development tables should follow the manuscript card style and clean accents already established in the `santri-table.blade.php` view.
- The live calculation of BMI requires Alpine.js to ensure that incomplete inputs (e.g., missing weight) do not throw JS errors and handle edge cases (like height = 0) gracefully.
