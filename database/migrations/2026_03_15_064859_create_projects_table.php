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
        Schema::create('project', function (Blueprint $table) { $table->id(); $table->foreignId("portfolio_id")->constrained("portfolio")->onDelete("cascade"); $table->string("project_title"); $table->string("project_category")->nullable(); $table->string("img_name")->nullable(); $table->string("video_link")->nullable(); $table->string("project_status")->nullable(); $table->timestamps(); });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('project');
    }
};
