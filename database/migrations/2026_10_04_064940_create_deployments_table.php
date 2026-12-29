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
        Schema::create('deployments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained('projects')->restrictOnDelete();
            $table->string('deployment_no', 30)->unique();
            $table->string('title', 255);
            $table->string('module', 150)->nullable();
            $table->string('change_type', 50)->default('feature');
            $table->unsignedTinyInteger('priority')->default(2)->comment('1 = Low, 2 = Medium, 3 = High, 4 = Critical');
            $table->text('description')->nullable();
            $table->unsignedTinyInteger('status')->default(1)->comment('1 = Open, 2 = Local Completed, 3 = UAT Completed, 4 = Production Completed')->index();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();
            $table->index(['project_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('deployments');
    }
};
