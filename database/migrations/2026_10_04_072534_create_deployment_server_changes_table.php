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
        Schema::create('deployment_server_changes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('deployment_id')->constrained('deployments')->cascadeOnDelete();
            $table->foreignId('environment_id')->nullable()->constrained('environments')->nullOnDelete();
            $table->unsignedTinyInteger('change_type')->comment('1 = Environment Variable, 2 = Server Config, 3 = PHP Config, 4 = Web Server Config, 5 = Queue/Worker, 6 = Cron Job, 7 = Storage, 8 = Cache, 9 = Permission, 10 = Other');
            $table->text('description');
            $table->timestamps();
            $table->index('change_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('deployment_server_changes');
    }
};
