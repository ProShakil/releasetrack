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
        Schema::create('deployment_database_changes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('deployment_id')->constrained('deployments')->cascadeOnDelete();
            $table->unsignedTinyInteger('change_type')->comment('1 = Create Table, 2 = Alter Table, 3 = Drop Table, 4 = Add Column, 5 = Modify Column, 6 = Drop Column, 7 = Add Index, 8 = Drop Index, 9 = Data Change, 10 = Other');
            $table->string('table_name', 150);
            $table->string('column_name', 150)->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
            $table->index('table_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('deployment_database_changes');
    }
};
