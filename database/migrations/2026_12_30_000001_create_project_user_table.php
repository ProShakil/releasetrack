<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('project_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['project_id', 'user_id']);
        });

        // Keep today's behaviour for existing data: every standard user keeps access to
        // every existing project. Admins can then remove access per project.
        $now = now();
        $rows = [];
        foreach (DB::table('users')->where('role', 2)->pluck('id') as $userId) {
            foreach (DB::table('projects')->pluck('id') as $projectId) {
                $rows[] = ['project_id' => $projectId, 'user_id' => $userId, 'created_at' => $now, 'updated_at' => $now];
            }
        }
        foreach (array_chunk($rows, 500) as $chunk) {
            DB::table('project_user')->insert($chunk);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('project_user');
    }
};