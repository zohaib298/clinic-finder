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
        // Nothing asked yet: start with the two questions, not a wall of names.
        if ($request->query() === []) {
            return $this->home();
        }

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

        // An urgent word with no department of its own ("accident", "saans"):
        // prefer places marked with an emergency department.
        $urgent = Specialities::isUrgent($need.' '.($filters['q'] ?? ''));
        if ($urgent && $need !== '' && ! $needDepartments) {
            $query->where('emergency', true);
        }

        $near ? $query->nearest(...$near) : $query->orderByDesc('emergency')->orderBy('name');

        $facilities = $query->paginate(20)->withQueryString();
        $nearestKm = $near && $facilities->currentPage() === 1 ? $facilities->first()?->distanceKm(...$near) : null;

        return view('facilities.index', [
            'facilities' => $facilities,
            'filters' => $filters,
            'near' => $near,
            'need' => $need,
            'needDepartments' => $needDepartments,
            'urgent' => $urgent || ($filters['emergency'] ?? false),
            'chosen' => $filters['speciality'] ?? (count($needDepartments) === 1 ? $needDepartments[0] : null),
            'heading' => $this->heading($filters, $needDepartments, $near !== null),
            'farFrom' => $nearestKm > 60 ? round($nearestKm) : null,
            'cities' => Facility::CITIES,
            'departments' => array_keys(Specialities::MAP),
            'points' => $facilities->getCollection()->values()->map(fn (Facility $f, int $i) => [
                'id' => $f->id, 'n' => $facilities->firstItem() + $i, 'name' => $f->name, 'lat' => $f->lat, 'lng' => $f->lng,
                'er' => $f->emergency, 'url' => route('facilities.show', $f).($near ? '?'.http_build_query(['lat' => $near[0], 'lng' => $near[1]]) : ''),
            ]),
        ]);
    }

    private function home(): View
    {
        $counts = Facility::selectRaw('city, count(*) as n')->groupBy('city')->pluck('n', 'city');

        return view('facilities.home', [
            'cities' => Facility::CITIES,
            'cityCounts' => collect(Facility::CITIES)->mapWithKeys(fn ($c) => [$c => $counts[$c] ?? 0]),
            'total' => $counts->sum(),
            'departments' => array_keys(Specialities::MAP),
            'labels' => array_combine(array_keys(Specialities::MAP), array_map([Specialities::class, 'short'], array_keys(Specialities::MAP))),
            'searchWords' => Specialities::searchWords(),
        ]);
    }

    /** "Eye hospitals near you", "Hospitals in Lahore with an emergency department"… */
    private function heading(array $filters, array $needDepartments, bool $near): string
    {
        $departments = isset($filters['speciality']) ? [$filters['speciality']] : $needDepartments;
        $what = match (true) {
            $departments !== [] => implode(' and ', array_map([Specialities::class, 'plural'], $departments)),
            ($filters['type'] ?? '') === 'hospital', ($filters['need'] ?? '') !== '' => 'Hospitals',
            ($filters['type'] ?? '') === 'clinic' => 'Clinics',
            default => 'Hospitals and clinics',
        };
        $where = isset($filters['city']) ? ' in '.$filters['city'] : ($near ? ' near you' : '');
        $emergency = ($filters['emergency'] ?? false) ? ' with an emergency department' : '';
        $matching = ($filters['q'] ?? '') !== '' ? ' matching “'.$filters['q'].'”' : '';

        return $what.$where.$emergency.$matching;
    }

    public function show(Request $request, Facility $facility): View
    {
        $place = $request->validate([
            'lat' => ['nullable', 'numeric', 'between:-90,90', 'required_with:lng'],
            'lng' => ['nullable', 'numeric', 'between:-180,180', 'required_with:lat'],
        ]);
        $near = isset($place['lat'], $place['lng']) ? [(float) $place['lat'], (float) $place['lng']] : null;
        $points = [['id' => $facility->id, 'name' => $facility->name, 'lat' => $facility->lat, 'lng' => $facility->lng, 'er' => $facility->emergency]];

        $nearby = Facility::whereKeyNot($facility->id)
            ->where('city', $facility->city)
            ->nearest($facility->lat, $facility->lng)
            ->limit(5)
            ->get();

        return view('facilities.show', compact('facility', 'nearby', 'near', 'points'));
    }
}
