<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->timestamps();
        });

        Schema::create('news', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->string('thumbnail')->nullable();
            $table->text('excerpt')->nullable();
            $table->longText('content');
            $table->boolean('is_published')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->dateTime('published_at')->nullable()->index();
            $table->unsignedInteger('views')->default(0);
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            // Penanda asal data hasil migrasi dari website lama (agar import aman diulang).
            $table->string('legacy_source', 50)->nullable();
            $table->unsignedBigInteger('legacy_id')->nullable();
            $table->timestamps();

            $table->unique(['legacy_source', 'legacy_id']);
            $table->index(['is_published', 'published_at']);
        });

        Schema::create('sliders', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('caption')->nullable();
            $table->string('image');
            $table->string('link')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('galleries', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('image');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('videos', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('youtube_id', 20);
            $table->text('description')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('menu_group', 30)->default('informasi-publik'); // informasi-publik | tentang-kami | layanan | none
            $table->longText('content')->nullable();
            $table->string('attachment')->nullable(); // PDF dokumen (DIPA, LKJIP, Renstra, dst.)
            $table->string('external_url')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('complaints', function (Blueprint $table) {
            $table->id();
            $table->string('ticket', 20)->unique();
            $table->string('name');
            $table->string('contact');
            $table->string('category');
            $table->text('message');
            $table->string('status', 20)->default('baru'); // baru | diproses | selesai | ditolak
            $table->text('admin_note')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });

        Schema::create('visits', function (Blueprint $table) {
            $table->id();
            $table->string('visitor_name');
            $table->string('nik', 30);
            $table->string('phone', 30);
            $table->string('email')->nullable();
            $table->string('prisoner_name');
            $table->string('relationship');
            $table->date('visit_date');
            $table->string('session')->nullable();
            $table->text('notes')->nullable();
            $table->string('status', 20)->default('menunggu'); // menunggu | disetujui | ditolak | selesai
            $table->text('admin_note')->nullable();
            $table->timestamps();
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->text('value')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['settings', 'visits', 'complaints', 'pages', 'videos', 'galleries', 'sliders', 'news', 'categories'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
