<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Support\Specialities;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FacilityController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'city' => ['nullable', 'in:'.implode(',', Facility::CITIES)],
            'q' => ['nullable', 'string', 'max:80'],
            'need' => ['nullable', 'string', 'max:80'],
            'speciality' => ['nullable', 'in:'.implode(',', array_keys(Specialities::MAP))],
            'type' => ['nullable', 'in:hospital,clinic'],
            'emergency' => ['nullable', 'boolean'],
            'lat' => ['nullable', 'numeric', 'between:-90,90', 'required_with:lng'],
            'lng' => ['nullable', 'numeric', 'between:-180,180', 'required_with:lat'],
        ]);

        $near = isset($filters['lat'], $filters['lng']) ? [(float) $filters['lat'], (float) $filters['lng']] : null;

        // "need" comes from the welcome question "which illness do you need a
        // hospital for?": it narrows to the matching departments when we
        // recognise the words, and otherwise shows the nearest hospitals.
        $need = trim($filters['need'] ?? '');
        $needDepartments = $need === '' ? [] : Specialities::fromQuery($need);

        $query = Facility::query()
            ->inCity($filters['city'] ?? null)
            ->search($filters['q'] ?? null)
            ->withSpeciality($filters['speciality'] ?? null)
            ->when($needDepartments, fn ($q) => $q->where(function ($w) use ($needDepartments) {
                foreach ($needDepartments as $d) {
                    $w->orWhere('specialities', 'like', "%{$d}%");
                }
            }))
            ->when($need !== '' && ! $needDepartments && empty($filters['type']), fn ($q) => $q->where('type', 'hospital'))
            ->when($filters['type'] ?? null, fn ($q, $t) => $q->where('type', $t))
            ->when($filters['emergency'] ?? false, fn ($q) => $q->where('emergency', true));

        $near ? $query->nearest(...$near) : $query->orderByDesc('emergency')->orderBy('name');

        $facilities = $query->paginate(20)->withQueryString();

        return view('facilities.index', [
            'facilities' => $facilities,
            'filters' => $filters,
            'near' => $near,
            'detected' => Specialities::fromQuery($filters['q'] ?? ''),
            'need' => $need,
            'needDepartments' => $needDepartments,
            'searchWords' => Specialities::searchWords(),
            'cities' => Facility::CITIES,
            'specialities' => Specialities::options(),
            'total' => Facility::count(),
        ]);
    }

    public function show(Request $request, Facility $facility): View
    {
        $nearby = Facility::whereKeyNot($facility->id)
            ->where('city', $facility->city)
            ->nearest($facility->lat, $facility->lng)
            ->limit(5)
            ->get();

        return view('facilities.show', compact('facility', 'nearby'));
    }
}
