<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('facilities', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('type', 20)->index();           // hospital | clinic
            $table->string('city', 40)->index();
            $table->decimal('lat', 10, 7);
            $table->decimal('lng', 10, 7);
            $table->string('address')->nullable();
            $table->string('phone', 60)->nullable();
            $table->string('website')->nullable();
            $table->boolean('emergency')->default(false)->index();
            $table->string('opening_hours')->nullable();
            $table->string('specialities')->default('');   // comma-separated keys, see App\Support\Specialities
            $table->string('source', 10)->default('osm');   // osm | manual
            $table->string('osm_ref', 30)->nullable()->unique(); // e.g. node/240218764
            $table->timestamps();

            $table->index(['lat', 'lng']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('facilities');
    }
};
