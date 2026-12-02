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
    Schema::table('medical_records', function (Blueprint $table) {
        $table->dropForeign(['patient_id']);
        $table->dropForeign(['staff_id']);

        $table->dropColumn(['patient_id', 'staff_id']);
    });
}

public function down(): void
{
    Schema::table('medical_records', function (Blueprint $table) {
        $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
        $table->foreignId('staff_id')->constrained('users')->cascadeOnDelete();
    });
}
};
