<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('resultados', function (Blueprint $table) {
            if (!Schema::hasColumn('resultados', 'safety_car')) {
                $table->boolean('safety_car')->default(false)->after('p3_piloto_id');
            }
            if (!Schema::hasColumn('resultados', 'abandono_piloto_id')) {
                $table->foreignId('abandono_piloto_id')->nullable()->after('safety_car')->constrained('pilotos')->onDelete('set null');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('resultados', function (Blueprint $table) {
            if (Schema::hasColumn('resultados', 'abandono_piloto_id')) {
                $table->dropForeign(['abandono_piloto_id']);
                $table->dropColumn('abandono_piloto_id');
            }
            if (Schema::hasColumn('resultados', 'safety_car')) {
                $table->dropColumn('safety_car');
            }
        });
    }
};
