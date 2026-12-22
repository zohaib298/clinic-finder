<?php

namespace Tests\Unit;

use App\Support\Specialities;
use PHPUnit\Framework\TestCase;

class SpecialitiesTest extends TestCase
{
    public function test_detects_departments_from_names(): void
    {
        $this->assertSame(['cardiology'], Specialities::detect('Punjab Institute of Cardiology'));
        $this->assertSame(['paediatrics'], Specialities::detect("The Children's Hospital"));
        $this->assertContains('ophthalmology', Specialities::detect('Al-Shifa Trust Eye Hospital'));
        $this->assertSame([], Specialities::detect('Polyclinic'));
    }

    public function test_maps_everyday_words_to_departments(): void
    {
        $this->assertSame(['cardiology'], Specialities::fromQuery('dil'));
        $this->assertSame(['ophthalmology'], Specialities::fromQuery('aankh ka doctor'));
        $this->assertSame(['paediatrics'], Specialities::fromQuery('bachon ka hospital'));
        $this->assertSame([], Specialities::fromQuery('shifa'));
    }

    public function test_does_not_read_a_department_out_of_the_middle_of_a_word(): void
    {
        $this->assertSame(['cardiology'], Specialities::detect('Tabba Heart Institute'));          // h-ear-t is not ENT
        $this->assertSame(['neurology'], Specialities::detect('Rabia Moon Institute of Neurology')); // ne-uro is not kidneys
        $this->assertSame([], Specialities::detect('Ghulab Devi Hospital'));                        // ghu-lab is not a lab
        $this->assertSame(['dentistry'], Specialities::detect('City Orthodontics'));
        $this->assertSame(['ent'], Specialities::detect('Rana Laser Ent Centre'));
    }
}
