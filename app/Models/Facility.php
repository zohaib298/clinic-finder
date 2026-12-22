<?php

namespace App\Models;

use App\Support\Specialities;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Facility extends Model
{
    use HasFactory;

    public const CITIES = ['Islamabad', 'Rawalpindi', 'Lahore', 'Karachi', 'Peshawar'];

    protected $fillable = [
        'name', 'type', 'city', 'lat', 'lng', 'address', 'phone', 'website',
        'emergency', 'opening_hours', 'specialities', 'source', 'osm_ref',
    ];

    protected function casts(): array
    {
        return [
            'lat' => 'float',
            'lng' => 'float',
            'emergency' => 'boolean',
        ];
    }

    /** @return list<string> */
    public function specialityKeys(): array
    {
        return array_values(array_filter(explode(',', (string) $this->specialities)));
    }

    /** @return list<string> */
    public function specialityLabels(): array
    {
        return array_map([Specialities::class, 'label'], $this->specialityKeys());
    }

    /** "Heart, Children, Teeth and 5 more" */
    public function departmentSummary(int $max = 3): string
    {
        $names = array_map([Specialities::class, 'short'], $this->specialityKeys());
        $more = count($names) - $max;

        return $more > 1 ? implode(', ', array_slice($names, 0, $max))." and {$more} more" : implode(', ', $names);
    }

    public function scopeInCity(Builder $q, ?string $city): Builder
    {
        return $city ? $q->where('city', $city) : $q;
    }

    /**
     * Free-text search: a department word ("dil", "eye") filters by department,
     * anything else is matched against the name and address.
     */
    public function scopeSearch(Builder $q, ?string $term): Builder
    {
        $term = trim((string) $term);
        if ($term === '') {
            return $q;
        }
        $departments = Specialities::fromQuery($term);

        return $q->where(function (Builder $w) use ($term, $departments) {
            $w->where('name', 'like', "%{$term}%")->orWhere('address', 'like', "%{$term}%");
            foreach ($departments as $d) {
                $w->orWhere('specialities', 'like', "%{$d}%");
            }
        });
    }

    public function scopeWithSpeciality(Builder $q, ?string $key): Builder
    {
        return $key ? $q->where('specialities', 'like', "%{$key}%") : $q;
    }

    /** Order by distance from a point (cheap planar approximation, fine at city scale). */
    public function scopeNearest(Builder $q, float $lat, float $lng): Builder
    {
        $k = cos(deg2rad($lat)) ** 2;

        return $q->orderByRaw('((lat - ?) * (lat - ?)) + ((lng - ?) * (lng - ?)) * ?', [$lat, $lat, $lng, $lng, $k]);
    }

    /** Great-circle distance in km. */
    public function distanceKm(float $lat, float $lng): float
    {
        $r = 6371;
        $dLat = deg2rad($this->lat - $lat);
        $dLng = deg2rad($this->lng - $lng);
        $a = sin($dLat / 2) ** 2 + cos(deg2rad($lat)) * cos(deg2rad($this->lat)) * sin($dLng / 2) ** 2;

        return round($r * 2 * atan2(sqrt($a), sqrt(1 - $a)), 1);
    }

    /** Compass bearing in degrees from a point to this place (0 = north). */
    public function bearingFrom(float $lat, float $lng): int
    {
        $dLng = deg2rad($this->lng - $lng);
        $y = sin($dLng) * cos(deg2rad($this->lat));
        $x = cos(deg2rad($lat)) * sin(deg2rad($this->lat)) - sin(deg2rad($lat)) * cos(deg2rad($this->lat)) * cos($dLng);

        return ((int) round(rad2deg(atan2($y, $x))) + 360) % 360;
    }

    public function compassFrom(float $lat, float $lng): string
    {
        $names = ['north', 'north-east', 'east', 'south-east', 'south', 'south-west', 'west', 'north-west'];

        return $names[(int) round($this->bearingFrom($lat, $lng) / 45) % 8];
    }

    public function telUrl(): ?string
    {
        // Listings can hold several numbers ("051 1234; 051 5678"): dial the first.
        $first = preg_split('/[;,\/]/', (string) $this->phone)[0];
        $digits = preg_replace('/[^0-9+]/', '', $first);

        return $digits === '' ? null : 'tel:'.$digits;
    }

    /** True only when the listing itself says round the clock. */
    public function isOpenAllHours(): bool
    {
        return trim((string) $this->opening_hours) === '24/7';
    }

    public function directionsUrl(): string
    {
        return "https://www.google.com/maps/dir/?api=1&destination={$this->lat},{$this->lng}";
    }

    public function osmUrl(): ?string
    {
        return $this->osm_ref ? "https://www.openstreetmap.org/{$this->osm_ref}" : null;
    }
}
