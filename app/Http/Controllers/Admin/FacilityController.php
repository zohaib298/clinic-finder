<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\FacilityRequest;
use App\Models\Facility;
use App\Support\Specialities;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FacilityController extends Controller
{
    public function index(Request $request): View
    {
        $facilities = Facility::query()
            ->inCity($request->query('city'))
            ->search($request->query('q'))
            ->latest('updated_at')
            ->paginate(25)
            ->withQueryString();

        return view('admin.index', [
            'facilities' => $facilities,
            'cities' => Facility::CITIES,
            'stats' => [
                'total' => Facility::count(),
                'emergency' => Facility::where('emergency', true)->count(),
                'manual' => Facility::where('source', 'manual')->count(),
            ],
        ]);
    }

    public function create(): View
    {
        return view('admin.form', ['facility' => new Facility(['type' => 'hospital', 'city' => 'Islamabad', 'lat' => 33.6938, 'lng' => 73.0652]), 'cities' => Facility::CITIES, 'specialities' => Specialities::options()]);
    }

    public function store(FacilityRequest $request): RedirectResponse
    {
        $facility = Facility::create($request->facilityData() + ['source' => 'manual']);

        return redirect()->route('admin.facilities.index')->with('status', "Added {$facility->name}.");
    }

    public function edit(Facility $facility): View
    {
        return view('admin.form', ['facility' => $facility, 'cities' => Facility::CITIES, 'specialities' => Specialities::options()]);
    }

    public function update(FacilityRequest $request, Facility $facility): RedirectResponse
    {
        $facility->update($request->facilityData());

        return redirect()->route('admin.facilities.index')->with('status', "Saved {$facility->name}.");
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        $facility->delete();

        return redirect()->route('admin.facilities.index')->with('status', "Removed {$facility->name}.");
    }
}
