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
        Schema::table('dispositions', function (Blueprint $table) {

            $table->foreignId('official_id')
                ->nullable()
                ->after('incoming_letter_id')
                ->constrained('officials')
                ->nullOnDelete();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('dispositions', function (Blueprint $table) {

            $table->dropForeign(['official_id']);
            $table->dropColumn('official_id');

        });
    }
};
