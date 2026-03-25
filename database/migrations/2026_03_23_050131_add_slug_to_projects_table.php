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
        Schema::table('projects', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique()->after('title');
        });
        
        // Populate existing projects with a basic slug from title
        $projects = \DB::table('projects')->get();
        foreach ($projects as $project) {
            \DB::table('projects')
                ->where('id', $project->id)
                ->update(['slug' => \Str::slug($project->title) . '-' . $project->id]);
        }
        
        // After population, we could make it non-nullable if we wanted, 
        // but nullable() is safer for now during the transition.
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn('slug');
        });
    }
};
