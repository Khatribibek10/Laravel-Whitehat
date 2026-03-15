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
        Schema::create('team_members', function (Blueprint $table) { $table->id(); $table->string("name"); $table->string("image")->nullable(); $table->string("degisnation")->nullable(); $table->date("joined_date")->nullable(); $table->string("facebook_link")->nullable(); $table->string("twitter_link")->nullable(); $table->string("instagram_link")->nullable(); $table->string("linkdin_link")->nullable(); $table->timestamps(); });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('team_members');
    }
};
