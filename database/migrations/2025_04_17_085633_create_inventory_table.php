<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('inventory', function (Blueprint $table) {
            $table->id();
            $table->string('office_name');
            $table->string('inventory_type');
            $table->string('inventory_name');
            $table->string('user_name');
            $table->integer('quantity')->default(0);
            $table->timestamp('created_at');
            $table->timestamp('updated_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Schema::dropIfExists('inventory');
        Schema::table('inventory', function (Blueprint $table) {
            $table->integer('quantity')->default(0)->change();
        });
    }
};