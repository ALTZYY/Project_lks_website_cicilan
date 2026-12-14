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
        Schema::table('validations', function (Blueprint $table) {
            $table->timestamps(); // adds nullable created_at and updated_at
        });
        Schema::table('instalment_apply_societies', function (Blueprint $table) {
            $table->timestamps(); // adds nullable created_at and updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('validations', function (Blueprint $table) {
            $table->dropTimestamps();
        });
        Schema::table('instalment_apply_societies', function (Blueprint $table) {
            $table->dropTimestamps();
        });
    }
};
