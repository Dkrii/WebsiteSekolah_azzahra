<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('orang_tuas', function (Blueprint $table) {
            if (! Schema::hasColumn('orang_tuas', 'father_phone')) {
                $table->string('father_phone')->nullable()->after('phone');
            }

            if (! Schema::hasColumn('orang_tuas', 'mother_phone')) {
                $table->string('mother_phone')->nullable()->after('father_phone');
            }
        });
    }

    public function down(): void
    {
        Schema::table('orang_tuas', function (Blueprint $table) {
            if (Schema::hasColumn('orang_tuas', 'mother_phone')) {
                $table->dropColumn('mother_phone');
            }

            if (Schema::hasColumn('orang_tuas', 'father_phone')) {
                $table->dropColumn('father_phone');
            }
        });
    }
};
