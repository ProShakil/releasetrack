<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('environments', function (Blueprint $table) {
            $table->unsignedSmallInteger('sort_order')->default(0)->after('code');
        });

        // Backfill: keep existing creation order as the promotion order.
        DB::table('environments')->update(['sort_order' => DB::raw('id')]);

        Schema::table('deployments', function (Blueprint $table) {
            $table->timestamp('scheduled_at')->nullable()->after('description');
            $table->text('rollback_notes')->nullable()->after('scheduled_at');
            $table->softDeletes();
        });

        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('deployment_id')->constrained('deployments')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action', 50)->index();
            $table->text('description');
            $table->timestamps();
            $table->index(['deployment_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');

        Schema::table('deployments', function (Blueprint $table) {
            $table->dropSoftDeletes();
            $table->dropColumn(['scheduled_at', 'rollback_notes']);
        });

        Schema::table('environments', function (Blueprint $table) {
            $table->dropColumn('sort_order');
        });
    }
};
