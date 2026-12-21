<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\FacilityResource;
use App\Models\Facility;
use App\Support\Specialities;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class FacilityController extends Controller
{
    /**
     * GET /api/facilities?city=Lahore&q=dil&emergency=1&lat=31.52&lng=74.35&per_page=10
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $f = $request->validate([
            'city' => ['nullable', 'in:'.implode(',', Facility::CITIES)],
            'q' => ['nullable', 'string', 'max:80'],
            'speciality' => ['nullable', 'in:'.implode(',', array_keys(Specialities::MAP))],
            'type' => ['nullable', 'in:hospital,clinic'],
            'emergency' => ['nullable', 'boolean'],
            'lat' => ['nullable', 'numeric', 'between:-90,90', 'required_with:lng'],
            'lng' => ['nullable', 'numeric', 'between:-180,180', 'required_with:lat'],
            'per_page' => ['nullable', 'integer', 'between:1,100'],
        ]);

        $query = Facility::query()
            ->inCity($f['city'] ?? null)
            ->search($f['q'] ?? null)
            ->withSpeciality($f['speciality'] ?? null)
            ->when($f['type'] ?? null, fn ($q, $t) => $q->where('type', $t))
            ->when($f['emergency'] ?? false, fn ($q) => $q->where('emergency', true));

        isset($f['lat'], $f['lng'])
            ? $query->nearest((float) $f['lat'], (float) $f['lng'])
            : $query->orderBy('name');

        return FacilityResource::collection($query->paginate($f['per_page'] ?? 20)->withQueryString());
    }

    public function show(Facility $facility): FacilityResource
    {
        return new FacilityResource($facility);
    }

    public function departments(): array
    {
        return ['data' => collect(Specialities::MAP)->map(fn ($v, $k) => ['key' => $k, 'label' => $v[0], 'search_words' => $v[2]])->values()];
    }
}
