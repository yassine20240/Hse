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
        Schema::table('products', function (Blueprint $table) {

            $table->string('code_fr')->nullable();
            $table->string('name_fr')->nullable();
            $table->text('description_fr')->nullable();
            $table->text('recommendedfor_fr')->nullable();
            $table->text('technicalinfo_fr')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['code_fr','name_fr', 'description_fr', 'recommendedfor_fr', 'technicalinfo_fr']);
        });
    }
};
