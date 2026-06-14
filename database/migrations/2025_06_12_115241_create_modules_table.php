<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateModulesTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('modules', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();          // e.g., blogs, pages
            $table->string('module_type')->unique();     // e.g., blog, page
            $table->string('view_prefix');             // e.g., admin.pages.blogs
            $table->string('title');                   // Display title

            $table->unsignedBigInteger('parent_id')->nullable(); // Foreign key to self
            $table->foreign('parent_id')->references('id')->on('modules')->onDelete('set null');

            $table->boolean('is_active')->default(1);  // Enable/disable module
            $table->timestamps();
            $table->softDeletes(); // 👈 Add this line
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('modules');
    }
}
