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
    Schema::table('budgets', function (Blueprint $table) {
        $table->enum('type', ['project', 'project_request'])->default('project')->after('project_id');
        $table->unsignedBigInteger('project_request_id')->nullable()->after('project_id');
        $table->foreign('project_request_id')->references('id')->on('project_requests')->onDelete('set null');
    });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('budgets', function (Blueprint $table) {
            //
        });
    }
};
