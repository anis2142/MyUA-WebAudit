<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Preserve university IDs, audit records and foreign key relationships.
        Schema::table('universities', function (Blueprint $table) {
            $table->dropColumn('cluster');
        });
    }

    public function down(): void
    {
        // Restore historical labels for the original 20 seeded universities.
        // Newly added or previously customised classifications cannot be inferred.
        Schema::table('universities', function (Blueprint $table) {
            $table->enum('cluster', ['Research', 'Comprehensive', 'Focused'])->nullable();
        });

        foreach ([
            'Research' => ['UM', 'UKM', 'USM', 'UPM', 'UTM'],
            'Comprehensive' => ['UiTM', 'UIAM', 'UMS', 'UNIMAS'],
            'Focused' => ['UUM', 'UPSI', 'UTHM', 'UTeM', 'UMPSA', 'UniMAP', 'UMT', 'UniSZA', 'UMK', 'USIM', 'UPNM'],
        ] as $label => $acronyms) {
            DB::table('universities')->whereIn('acronym', $acronyms)->update(['cluster' => $label]);
        }
    }
};
