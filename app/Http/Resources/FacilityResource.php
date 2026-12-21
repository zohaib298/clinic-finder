<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Facility */
class FacilityResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $lat = $request->query('lat');
        $lng = $request->query('lng');

        return [
            'id' => $this->id,
            'name' => $this->name,
            'type' => $this->type,
            'city' => $this->city,
            'location' => ['lat' => $this->lat, 'lng' => $this->lng],
            'distance_km' => is_numeric($lat) && is_numeric($lng) ? $this->distanceKm((float) $lat, (float) $lng) : null,
            'address' => $this->address,
            'phone' => $this->phone,
            'website' => $this->website,
            'emergency_24_7' => $this->emergency,
            'opening_hours' => $this->opening_hours,
            'departments' => $this->specialityKeys(),
            'source' => $this->source === 'osm' ? 'OpenStreetMap contributors (ODbL)' : 'manual',
            'directions_url' => $this->directionsUrl(),
        ];
    }
}
