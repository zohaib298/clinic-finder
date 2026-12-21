<?php

namespace App\Http\Requests;

use App\Models\Facility;
use App\Support\Specialities;
use Illuminate\Foundation\Http\FormRequest;

class FacilityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:190'],
            'type' => ['required', 'in:hospital,clinic'],
            'city' => ['required', 'in:'.implode(',', Facility::CITIES)],
            'lat' => ['required', 'numeric', 'between:-90,90'],
            'lng' => ['required', 'numeric', 'between:-180,180'],
            'address' => ['nullable', 'string', 'max:190'],
            'phone' => ['nullable', 'string', 'max:60'],
            'website' => ['nullable', 'url', 'max:190'],
            'emergency' => ['boolean'],
            'opening_hours' => ['nullable', 'string', 'max:190'],
            'specialities' => ['array'],
            'specialities.*' => ['in:'.implode(',', array_keys(Specialities::MAP))],
        ];
    }

    /** Data ready for the model: departments stored as a comma list. */
    public function facilityData(): array
    {
        $data = $this->validated();
        $data['emergency'] = $this->boolean('emergency');
        $data['specialities'] = implode(',', $data['specialities'] ?? []);

        return $data;
    }
}
