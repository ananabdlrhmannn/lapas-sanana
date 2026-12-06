<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Modul internal: Kepegawaian, Koperasi (Keuangan), dan BMN.
 * Semua nominal uang disimpan dalam Rupiah bulat (tanpa desimal).
 */
return new class extends Migration
{
    public function up(): void
    {
        // ------------------------------------------------------------ Kepegawaian
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('nip', 18)->nullable()->unique();
            $table->string('name');
            $table->char('gender', 1)->nullable(); // L / P
            $table->string('birth_place', 100)->nullable();
            $table->date('birth_date')->nullable();
            $table->string('employment_status', 20)->default('PNS'); // PNS | CPNS | PPPK | Honorer
            $table->string('rank', 60)->nullable();   // pangkat, mis. Penata Muda
            $table->string('grade', 10)->nullable();  // golongan, mis. III/a
            $table->date('rank_tmt')->nullable();
            $table->string('position')->nullable();   // jabatan
            $table->date('position_tmt')->nullable();
            $table->string('unit', 100)->nullable();  // bagian / seksi
            $table->string('education', 100)->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->string('photo')->nullable();      // disk privat
            $table->unsignedTinyInteger('retirement_age')->default(58);
            $table->boolean('is_active')->default(true);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('employee_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $table->string('type', 50);
            $table->string('title');
            $table->string('path');
            $table->string('mime', 100)->nullable();
            $table->unsignedBigInteger('size')->default(0);
            $table->timestamps();
        });

        // ------------------------------------------------------------ Koperasi
        Schema::create('coop_members', function (Blueprint $table) {
            $table->id();
            $table->string('member_no', 20)->unique();
            $table->foreignId('employee_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('nip', 18)->nullable();
            $table->string('phone', 30)->nullable();
            $table->date('joined_at')->nullable();
            $table->string('status', 10)->default('aktif'); // aktif | keluar
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('coop_cash', function (Blueprint $table) {
            $table->id();
            $table->date('date')->index();
            $table->string('type', 6); // masuk | keluar
            $table->string('category', 60);
            $table->string('description')->nullable();
            $table->unsignedBigInteger('amount');
            $table->string('attachment')->nullable(); // disk privat
            $table->nullableMorphs('source'); // asal otomatis: pinjaman, angsuran, simpanan, penjualan, belanja
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('coop_savings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('member_id')->constrained('coop_members')->cascadeOnDelete();
            $table->date('date');
            $table->string('type', 10);      // pokok | wajib | sukarela
            $table->string('direction', 6);  // setor | tarik
            $table->unsignedBigInteger('amount');
            $table->string('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('coop_loans', function (Blueprint $table) {
            $table->id();
            $table->string('loan_no', 20)->unique();
            $table->foreignId('member_id')->constrained('coop_members')->cascadeOnDelete();
            $table->date('date');
            $table->unsignedBigInteger('principal');
            $table->decimal('interest_rate', 5, 2)->default(0); // % per bulan (flat)
            $table->unsignedSmallInteger('tenor_months');
            $table->unsignedBigInteger('installment');
            $table->unsignedBigInteger('total');
            $table->string('purpose')->nullable();
            $table->string('status', 10)->default('berjalan'); // berjalan | lunas
            $table->timestamps();
        });

        Schema::create('coop_loan_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('loan_id')->constrained('coop_loans')->cascadeOnDelete();
            $table->date('date');
            $table->unsignedBigInteger('amount');
            $table->string('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('coop_products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('unit', 20)->default('pcs');
            $table->unsignedBigInteger('buy_price')->default(0);
            $table->unsignedBigInteger('sell_price')->default(0);
            $table->integer('stock')->default(0);
            $table->integer('min_stock')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('coop_sales', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_no', 20)->unique();
            $table->date('date')->index();
            $table->foreignId('member_id')->nullable()->constrained('coop_members')->nullOnDelete();
            $table->string('customer')->nullable();
            $table->unsignedBigInteger('total');
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('coop_sale_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_id')->constrained('coop_sales')->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained('coop_products')->nullOnDelete();
            $table->string('product_name');
            $table->integer('qty');
            $table->unsignedBigInteger('price');
            $table->unsignedBigInteger('buy_price')->default(0);
            $table->unsignedBigInteger('subtotal');
        });

        Schema::create('coop_purchases', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->foreignId('product_id')->constrained('coop_products')->cascadeOnDelete();
            $table->integer('qty');
            $table->unsignedBigInteger('unit_cost');
            $table->unsignedBigInteger('total');
            $table->string('supplier')->nullable();
            $table->timestamps();
        });

        // ------------------------------------------------------------ BMN
        Schema::create('assets', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->index();     // kode barang
            $table->string('nup', 20)->nullable();   // nomor urut pendaftaran
            $table->string('name');
            $table->string('category', 60)->index();
            $table->string('brand')->nullable();     // merek / tipe
            $table->text('specification')->nullable();
            $table->date('acquired_at')->nullable();
            $table->unsignedBigInteger('value')->default(0);
            $table->unsignedInteger('quantity')->default(1);
            $table->string('unit', 20)->default('unit');
            $table->string('condition', 20)->default('Baik'); // Baik | Rusak Ringan | Rusak Berat
            $table->string('location')->nullable();
            $table->string('holder')->nullable();    // penanggung jawab / pemakai
            $table->string('status', 20)->default('Aktif'); // Aktif | Dipinjam | Usul Hapus | Dihapus
            $table->text('notes')->nullable();
            $table->string('qr_token', 40)->unique();
            $table->timestamps();
            $table->unique(['code', 'nup']);
        });

        Schema::create('asset_files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id')->constrained()->cascadeOnDelete();
            $table->string('kind', 10); // image | document
            $table->string('title');
            $table->string('path');
            $table->string('mime', 100)->nullable();
            $table->unsignedBigInteger('size')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['asset_files', 'assets', 'coop_purchases', 'coop_sale_items', 'coop_sales', 'coop_products',
            'coop_loan_payments', 'coop_loans', 'coop_savings', 'coop_cash', 'coop_members', 'employee_documents', 'employees'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
