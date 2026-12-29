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
        Schema::create('deployment_files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('deployment_id')->constrained('deployments')->cascadeOnDelete();
            $table->unsignedTinyInteger('file_type')->comment('1 = Controller, 2 = Model, 3 = Service, 4 = Repository, 5 = Request, 6 = View, 7 = Route, 8 = Middleware, 9 = Job, 10 = Command, 11 = Migration, 12 = Config, 13 = JavaScript, 14 = CSS, 15 = Other');
            $table->text('file_path');
            $table->unsignedTinyInteger('change_type')->default(1)->comment('1 = Added, 2 = Modified, 3 = Deleted');
            $table->text('description')->nullable();
            $table->timestamps();
            $table->index('file_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('deployment_files');
    }
};
