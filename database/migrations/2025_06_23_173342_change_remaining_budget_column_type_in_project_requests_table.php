<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
{
    Schema::table('project_requests', function (Blueprint $table) {
        $table->decimal('remaining_budget', 15, 2)->change();
    });
}

public function down()
{
    Schema::table('project_requests', function (Blueprint $table) {
        $table->unsignedBigInteger('remaining_budget')->default(0)->change();
    });
}

};
