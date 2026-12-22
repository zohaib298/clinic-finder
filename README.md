# Clinic Finder Pakistan

Find hospitals and clinics in Islamabad, Rawalpindi, Lahore, Karachi and Peshawar — by name, area, department or distance from you.

**Live demo:** https://clinic-finder-pk.vercel.app  ·  **Admin demo:** open `/login` and press *Open admin demo* (changes reset on their own)

## What it does

- **Asks first, then shows the nearest.** On opening, the site asks for the visitor's location, then *"What do you need a hospital for?"* (aap ko kis marz ke liye hospital chahiye?). Type it — "dil", "pathri", "fracture", "aankh ka masla" — or pick a department, and the hospitals for it are listed nearest first. If location is blocked, it asks for the city instead; if the illness isn't recognised, it shows the nearest hospitals.
- **Search the way people talk.** "dil", "aankh ka doctor", "bachon ka hospital", "daant" are mapped to departments (cardiology, eye, children, dental …) alongside plain name and area search.
- **Nearest to me.** The browser's location sorts results by distance and shows kilometres.
- **Map.** Results on an OpenStreetMap map (Leaflet); emergency departments in red; pins carry the same number as the list.
- **Filters** for department, city, hospital or clinic, and places marked with an emergency department.
- **Urgent words** ("chest pain", "accident", "saans") put a "Call 1122" button above the results.
- **Nearest place as a road sign**: name, distance and an arrow pointing the way, worked out from the real bearing.
- **Facility page** with directions, click-to-call, opening hours and the five nearest alternatives.
- **Admin** (Laravel auth): add, edit and delete facilities, set the location by clicking the map, tick departments.
- **Public JSON API** — `GET /api/facilities`, `/api/facilities/{id}`, `/api/departments` with filters, distance sorting and pagination, rate-limited.
- **Emergency banner** pointing to 1122 / 115 on every page.

## Data

1,336 hospitals and clinics exported from OpenStreetMap with the Overpass API (© OpenStreetMap contributors, ODbL) — see `database/data/*.csv` and `database/seeders/FacilitySeeder.php`. Departments are detected from names and OSM speciality tags (`app/Support/Specialities.php`). Map data can be out of date; the app tells visitors to call before going.

## Stack

Laravel 13 · PHP 8.3 · SQLite (MySQL works unchanged) · Blade · Tailwind CSS 4 · Leaflet · PHPUnit

## Run it locally

```bash
composer install
cp .env.example .env && php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
npm install && npm run build
php artisan serve
```

Tests: `php artisan test` (search by Roman Urdu words, filters, distance sorting, API validation, admin auth and CRUD).

## Deployment

Deployed on Vercel with the `vercel-php` runtime (`vercel.json`, `api/index.php`). The bundled database is copied to `/tmp` per server instance, so the public admin demo can be edited without affecting anything else. For a real installation set your own `APP_KEY` and point `DB_*` at MySQL.

Fonts: Overpass and Noto Nastaliq Urdu (OFL). Icons: Tabler (MIT).

Built by [Zohaib Mustafa](https://portfolio-lilac-ten-70.vercel.app).
