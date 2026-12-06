<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('officials', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('position');
            $table->string('nip', 18)->nullable()->unique();
            $table->string('photo')->nullable();
            // Tingkat pada bagan: 1 = Pimpinan, 2 = Pejabat Struktural, 3 = Pejabat Pelaksana / Kasubsi
            $table->unsignedTinyInteger('level')->default(2);
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Halaman "Struktur Organisasi" bawaan (masih kosong) diganti fitur ini.
        if (Schema::hasTable('pages')) {
            DB::table('pages')->where('slug', 'struktur-organisasi')
                ->whereNull('attachment')
                ->where(fn ($q) => $q->whereNull('content')->orWhere('content', ''))
                ->delete();
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('officials');
    }
};
