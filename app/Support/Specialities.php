<?php

namespace App\Support;

/**
 * Departments a visitor can search for, how to spot them in a facility's
 * name or OpenStreetMap tags, and the everyday words (English and Roman Urdu)
 * people type when they look for them.
 */
class Specialities
{
    /**
     * key => [label, words found in names/tags, words people search with].
     *
     * Name words match from the start of a word ("cardi" finds "Cardiology");
     * a trailing "$" means the whole word, so "ear$" does not match "heart".
     */
    public const MAP = [
        'cardiology' => ['Heart (Cardiology)', ['heart', 'cardi'], ['heart', 'dil', 'cardiology', 'cardiac', 'heart attack', 'chest pain', 'seene', 'seena', 'blood pressure', 'bp', 'dhadkan']],
        'paediatrics' => ['Children (Paediatrics)', ['child', 'kids', 'paed', 'pediat'], ['child', 'children', 'baby', 'bacha', 'bachay', 'bachon', 'bachi', 'paediatric', 'pediatric', 'newborn', 'nawmolood']],
        'gynaecology' => ['Women & maternity (Gynae)', ['maternity', 'mother', 'gyn', 'women', 'obstet', 'fertil', 'ivf$'], ['gynae', 'gynaecology', 'gynecology', 'maternity', 'delivery', 'pregnancy', 'pregnant', 'zachgi', 'hamal', 'women', 'aurat', 'khawateen']],
        'orthopaedics' => ['Bones & joints (Ortho)', ['bone', 'orthop', 'ortho$', 'joint', 'spine', 'fractur'], ['bone', 'bones', 'haddi', 'haddiyon', 'joint', 'joints', 'jor', 'joron', 'fracture', 'ortho', 'spine', 'kamar', 'back pain', 'ghutna', 'ghutnay', 'knee']],
        'ophthalmology' => ['Eye (Ophthalmology)', ['eye', 'ophthal', 'vision', 'optic'], ['eye', 'eyes', 'aankh', 'aankhon', 'ankh', 'vision', 'nazar', 'motia', 'cataract', 'ophthalmology']],
        'dentistry' => ['Dental', ['dental', 'dentist', 'teeth', 'tooth', 'orthodont'], ['dental', 'dentist', 'teeth', 'tooth', 'toothache', 'daant', 'dant', 'daanton', 'masooray']],
        'nephrology' => ['Kidney & dialysis', ['kidney', 'dialys', 'renal', 'nephro', 'urolog'], ['kidney', 'kidneys', 'gurda', 'gurday', 'gurdon', 'dialysis', 'urology', 'pathri', 'stone', 'urine', 'peshab']],
        'neurology' => ['Brain & nerves (Neurology)', ['neuro', 'brain', 'stroke'], ['brain', 'dimagh', 'nerves', 'neurology', 'neuro', 'stroke', 'falij', 'epilepsy', 'mirgi', 'migraine', 'sar dard', 'headache']],
        'ent' => ['Ear, nose & throat (ENT)', ['ent$', 'e.n.t', 'ear$', 'throat', 'otolaryng'], ['ent', 'ear', 'kaan', 'throat', 'gala', 'galay', 'nose', 'naak', 'sinus', 'tonsil', 'tonsils']],
        'dermatology' => ['Skin (Dermatology)', ['skin', 'derma'], ['skin', 'jild', 'derma', 'dermatology', 'allergy', 'kharish', 'khujli', 'acne', 'pimples', 'daane', 'eczema']],
        'oncology' => ['Cancer (Oncology)', ['cancer', 'onco', 'tumo'], ['cancer', 'oncology', 'tumour', 'tumor', 'rasoli']],
        'psychiatry' => ['Mental health', ['psych', 'neuropsych', 'mental', 'addict'], ['mental', 'psychiatry', 'psychiatrist', 'depression', 'anxiety', 'tension', 'rehab', 'nasha', 'addiction', 'zehni']],
        'diagnostics' => ['Lab & diagnostics', ['lab$', 'labs$', 'laborator', 'diagnos', 'radiolog', 'imaging', 'x-ray', 'mri$', 'ultrasound'], ['lab', 'test', 'tests', 'blood test', 'xray', 'x-ray', 'mri', 'ct scan', 'ultrasound']],
    ];

    /** key => [short name, Urdu name, icon, how a list of them is titled] */
    private const DISPLAY = [
        'cardiology' => ['Heart', 'دل', 'heartbeat', 'Heart hospitals'],
        'paediatrics' => ['Children', 'بچے', 'baby-carriage', 'Children’s hospitals'],
        'gynaecology' => ['Women & maternity', 'خواتین و زچگی', 'woman', 'Women’s and maternity hospitals'],
        'orthopaedics' => ['Bones & joints', 'ہڈی اور جوڑ', 'bone', 'Bone and joint hospitals'],
        'ophthalmology' => ['Eyes', 'آنکھیں', 'eye', 'Eye hospitals'],
        'dentistry' => ['Teeth', 'دانت', 'dental', 'Dental hospitals and clinics'],
        'nephrology' => ['Kidneys', 'گردے', 'droplet', 'Kidney and dialysis centres'],
        'neurology' => ['Brain & nerves', 'دماغ اور اعصاب', 'brain', 'Brain and nerve hospitals'],
        'ent' => ['Ear, nose, throat', 'کان، ناک، گلا', 'ear', 'Ear, nose and throat hospitals'],
        'dermatology' => ['Skin', 'جلد', 'bandage', 'Skin hospitals and clinics'],
        'oncology' => ['Cancer', 'کینسر', 'ribbon-health', 'Cancer hospitals'],
        'psychiatry' => ['Mental health', 'ذہنی صحت', 'mood-heart', 'Mental health centres'],
        'diagnostics' => ['Lab tests', 'لیب ٹیسٹ', 'microscope', 'Labs and test centres'],
    ];

    /** Words that mean "call an ambulance first, look at the list second". */
    private const URGENT = [
        'heart attack', 'chest pain', 'seene', 'seena', 'stroke', 'falij', 'unconscious', 'behosh', 'bleeding',
        'khoon beh', 'accident', 'breathing', 'saans', 'poison', 'zeher', 'burn', 'burns', 'jal gaya', 'jal gayi',
        'snake', 'saanp', 'suicide', 'khudkushi', 'emergency',
    ];

    public static function short(string $key): string
    {
        return self::DISPLAY[$key][0] ?? self::label($key);
    }

    public static function urdu(string $key): string
    {
        return self::DISPLAY[$key][1] ?? '';
    }

    public static function icon(string $key): string
    {
        return self::DISPLAY[$key][2] ?? 'building-hospital';
    }

    /** "Eye hospitals", "Labs and test centres"… */
    public static function plural(string $key): string
    {
        return self::DISPLAY[$key][3] ?? 'Hospitals';
    }

    public static function isUrgent(string $text): bool
    {
        return self::hasWord($text, self::URGENT);
    }

    /** @param list<string> $words */
    private static function hasWord(string $text, array $words): bool
    {
        $text = strtolower($text);
        foreach ($words as $w) {
            if (preg_match('/\b'.preg_quote($w, '/').'\b/', $text)) {
                return true;
            }
        }

        return false;
    }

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
                $whole = str_ends_with($w, '$');
                $pattern = '/(?<![a-z0-9])'.preg_quote(rtrim($w, '$'), '/').($whole ? '(?![a-z0-9])' : '').'/';
                if (preg_match($pattern, $hay)) {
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
        $found = [];
        foreach (self::MAP as $key => [, , $searchWords]) {
            if (self::hasWord($q, $searchWords)) {
                $found[] = $key;
            }
        }

        return $found;
    }
}
