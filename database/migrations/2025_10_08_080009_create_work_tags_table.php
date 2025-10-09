<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Removes the foreign key constraints from the work_tags table.
     */
    public function up(): void
    {
        Schema::table('work_tags', function (Blueprint $table) {
            
            $table->dropForeign(['work_id']);
            $table->dropForeign(['tag_id']);
            
           
        });
    }

    /**
     * Reverse the migrations.
     * Re-adds the foreign key constraints.
     */
    public function down(): void
    {
        Schema::table('work_tags', function (Blueprint $table) {
           
            $table->foreignId('work_id')->constrained()->onDelete('cascade');
            $table->foreignId('tag_id')->constrained()->onDelete('cascade');
        });
    }
};