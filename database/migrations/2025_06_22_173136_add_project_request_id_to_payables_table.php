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

                Schema::table('payables', function (Blueprint $table) {
                    $table->foreignId('project_request_id')
                        ->after('partner_id')
                        ->nullable()
                        ->constrained('project_requests')
                        ->onDelete('set null'); // optional, sesuai kebutuhan
                });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
     Schema::table('payables', function (Blueprint $table) {
        $table->dropForeign(['project_request_id']);
        $table->dropColumn('project_request_id');
    });
    }
};
