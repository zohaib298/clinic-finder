<?php

namespace Database\Seeders;

use App\Models\Facility;
use App\Support\Specialities;
use Illuminate\Database\Seeder;

/**
 * Imports hospitals and clinics exported from OpenStreetMap (© OpenStreetMap
 * contributors, ODbL) with the Overpass API. One CSV per area, "|" separated.
 */
class FacilitySeeder extends Seeder
{
    private const FILES = [
        'isb_h.csv' => null,   // Islamabad / Rawalpindi — split by latitude below
        'isb_c.csv' => null,
        'lhr_h.csv' => 'Lahore',
        'khi_h.csv' => 'Karachi',
        'pew_h.csv' => 'Peshawar',
    ];

    public function run(): void
    {
        $rows = [];
        $now = now();

        foreach (self::FILES as $file => $city) {
            $path = database_path("data/{$file}");
            if (! is_file($path)) {
                continue;
            }
            $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            $header = array_map(fn ($h) => ltrim($h, '@'), explode('|', array_shift($lines)));

            foreach ($lines as $line) {
                $r = array_combine($header, array_pad(explode('|', $line), count($header), ''));
                // Overpass CSV wraps values that contain commas in double quotes.
                $r = array_map(fn ($v) => trim(str_replace('""', '"', preg_replace('/^"(.*)"$/s', '$1', trim($v)))), $r);
                $name = $r['name'];
                if ($name === '' || preg_match('/\bvet(erinary)?\b|animal|pet clinic|\btest(ing)?\b/i', $name)) {
                    continue;
                }
                $lat = (float) $r['lat'];
                $lng = (float) $r['lon'];
                $ref = $r['type'].'/'.$r['id'];
                if (isset($rows[$ref]) || ! $lat || ! $lng) {
                    continue;
                }
                // The Islamabad file also covers Rawalpindi: the twin cities meet around 33.645°N.
                $resolvedCity = $city ?? ($lat < 33.645 ? 'Rawalpindi' : 'Islamabad');

                $address = trim($r['addr:full'] ?: $r['addr:street']);
                $phone = trim($r['phone'] ?: $r['contact:phone']);

                $rows[$ref] = [
                    'name' => mb_substr($name, 0, 190),
                    'type' => $r['amenity'] === 'clinic' ? 'clinic' : 'hospital',
                    'city' => $resolvedCity,
                    'lat' => $lat,
                    'lng' => $lng,
                    'address' => $address !== '' ? mb_substr($address, 0, 190) : null,
                    'phone' => $phone !== '' ? mb_substr(explode(';', $phone)[0], 0, 60) : null,
                    'website' => trim($r['website']) ?: null,
                    'emergency' => strtolower(trim($r['emergency'])) === 'yes',
                    'opening_hours' => trim($r['opening_hours']) ?: null,
                    'specialities' => implode(',', Specialities::detect($name, $r['healthcare:speciality'])),
                    'source' => 'osm',
                    'osm_ref' => $ref,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        foreach (array_chunk(array_values($rows), 200) as $chunk) {
            Facility::insert($chunk);
        }
    }
}
