<?php

namespace App\Support;

/**
 * Departments a visitor can search for, how to spot them in a facility's
 * name or OpenStreetMap tags, and the everyday words (English and Roman Urdu)
 * people type when they look for them.
 */
class Specialities
{
    /** key => [label, words found in names/tags, words people search with] */
    public const MAP = [
        'cardiology' => ['Heart (Cardiology)', ['heart', 'cardiac', 'cardio'], ['heart', 'dil', 'cardiology', 'cardiac', 'heart attack', 'chest pain', 'seene', 'seena', 'blood pressure', 'bp', 'dhadkan']],
        'paediatrics' => ['Children (Paediatrics)', ['child', 'children', 'kids', 'paed', 'pediatric', 'paediatric'], ['child', 'children', 'baby', 'bacha', 'bachay', 'bachon', 'bachi', 'paediatric', 'pediatric', 'newborn', 'nawmolood']],
        'ophthalmology' => ['Eye (Ophthalmology)', ['eye', 'ophthal', 'vision', 'optic'], ['eye', 'eyes', 'aankh', 'aankhon', 'ankh', 'vision', 'nazar', 'motia', 'cataract', 'ophthalmology']],
        'dentistry' => ['Dental', ['dental', 'dentist', 'teeth', 'tooth', 'orthodont'], ['dental', 'dentist', 'teeth', 'tooth', 'toothache', 'daant', 'dant', 'daanton', 'masooray']],
        'gynaecology' => ['Women & maternity (Gynae)', ['maternity', 'mother', 'gynae', 'gynec', 'gyn', 'women', 'obstet', 'fertility', 'ivf'], ['gynae', 'gynaecology', 'gynecology', 'maternity', 'delivery', 'pregnancy', 'pregnant', 'zachgi', 'hamal', 'women', 'aurat', 'khawateen']],
        'orthopaedics' => ['Bones & joints (Ortho)', ['bone', 'ortho', 'joint', 'spine', 'fracture'], ['bone', 'bones', 'haddi', 'haddiyon', 'joint', 'joints', 'jor', 'joron', 'fracture', 'ortho', 'spine', 'kamar', 'back pain', 'ghutna', 'ghutnay', 'knee']],
        'ent' => ['Ear, nose & throat (ENT)', [' ent ', 'e.n.t', 'ear', 'throat'], ['ent', 'ear', 'kaan', 'throat', 'gala', 'galay', 'nose', 'naak', 'sinus', 'tonsil', 'tonsils']],
        'oncology' => ['Cancer (Oncology)', ['cancer', 'onco', 'tumour', 'tumor'], ['cancer', 'oncology', 'tumour', 'tumor', 'rasoli']],
        'nephrology' => ['Kidney & dialysis', ['kidney', 'dialysis', 'renal', 'nephro', 'urology', 'uro'], ['kidney', 'kidneys', 'gurda', 'gurday', 'gurdon', 'dialysis', 'urology', 'pathri', 'stone', 'urine', 'peshab']],
        'psychiatry' => ['Mental health', ['psych', 'mental', 'rehab'], ['mental', 'psychiatry', 'psychiatrist', 'depression', 'anxiety', 'tension', 'rehab', 'nasha', 'addiction', 'zehni']],
        'dermatology' => ['Skin (Dermatology)', ['skin', 'derma', 'cosmetic', 'laser'], ['skin', 'jild', 'derma', 'dermatology', 'allergy', 'kharish', 'khujli', 'acne', 'pimples', 'daane', 'eczema']],
        'diagnostics' => ['Lab & diagnostics', ['lab', 'diagnostic', 'radiology', 'imaging', 'x-ray', 'mri'], ['lab', 'test', 'tests', 'blood test', 'xray', 'x-ray', 'mri', 'ct scan', 'ultrasound']],
    ];

    /** key => everyday search words, for the browser-side "which department?" hint. */
    public static function searchWords(): array
    {
        return array_map(fn ($v) => $v[2], self::MAP);
    }

    public static function label(string $key): string
    {
        return self::MAP[$key][0] ?? ucfirst($key);
    }

    /** @return array<string,string> key => label */
    public static function options(): array
    {
        return array_map(fn ($v) => $v[0], self::MAP);
    }

    /** Departments that a facility's name and OSM speciality tag point to. */
    public static function detect(string $name, string $osmSpeciality = ''): array
    {
        $hay = ' '.strtolower(preg_replace('/[^a-z0-9.\- ]/i', ' ', $name.' '.str_replace([';', ','], ' ', $osmSpeciality))).' ';
        $found = [];
        foreach (self::MAP as $key => [, $nameWords]) {
            foreach ($nameWords as $w) {
                if (str_contains($hay, $w)) {
                    $found[] = $key;
                    break;
                }
            }
        }

        return $found;
    }

    /** Departments matching what a visitor typed, e.g. "dil" -> cardiology. */
    public static function fromQuery(string $q): array
    {
        $q = ' '.strtolower(trim($q)).' ';
        $found = [];
        foreach (self::MAP as $key => [, , $searchWords]) {
            foreach ($searchWords as $w) {
                if (preg_match('/\b'.preg_quote($w, '/').'\b/', $q)) {
                    $found[] = $key;
                    break;
                }
            }
        }

        return $found;
    }
}
