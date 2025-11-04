<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasColumn('stok_akan_dibelis', 'bukti_pembelian')) {
            Schema::table('stok_akan_dibelis', function (Blueprint $table) {
                $table->string('bukti_pembelian')->nullable()->after('jumlah');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('stok_akan_dibelis', 'bukti_pembelian')) {
            Schema::table('stok_akan_dibelis', function (Blueprint $table) {
                $table->dropColumn('bukti_pembelian');
            });
        }
    }
};
