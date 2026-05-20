<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('portfolio', function (Blueprint $table): void {
            $table->string('slug')->nullable()->unique()->after('portfolio_name');
            $table->string('portfolio_excerpt')->nullable()->after('portfolio_logo');
            $table->longText('portfolio_details')->nullable()->after('portfolio_excerpt');
        });

        Schema::table('project', function (Blueprint $table): void {
            $table->string('slug')->nullable()->unique()->after('project_title');
            $table->longText('project_details')->nullable()->after('project_title');
            $table->unsignedInteger('sort_order')->default(0)->after('project_status');
        });

        foreach (DB::table('portfolio')->select('id', 'portfolio_name')->get() as $portfolio) {
            DB::table('portfolio')
                ->where('id', $portfolio->id)
                ->update(['slug' => $this->uniqueSlug('portfolio', $portfolio->portfolio_name, $portfolio->id)]);
        }

        foreach (DB::table('project')->select('id', 'project_title')->get() as $project) {
            DB::table('project')
                ->where('id', $project->id)
                ->update(['slug' => $this->uniqueSlug('project', $project->project_title, $project->id)]);
        }
    }

    public function down(): void
    {
        Schema::table('project', function (Blueprint $table): void {
            $table->dropColumn(['slug', 'project_details', 'sort_order']);
        });

        Schema::table('portfolio', function (Blueprint $table): void {
            $table->dropColumn(['slug', 'portfolio_excerpt', 'portfolio_details']);
        });
    }

    private function uniqueSlug(string $table, string $value, int $ignoreId): string
    {
        $baseSlug = Str::slug($value) ?: 'item';
        $slug = $baseSlug;
        $counter = 2;

        while (DB::table($table)
            ->where('id', '!=', $ignoreId)
            ->where('slug', $slug)
            ->exists()) {
            $slug = $baseSlug.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
};
