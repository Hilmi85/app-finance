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
    Schema::table('journals', function (Blueprint $table) {
        $table->foreignId('transaction_id')->nullable()->constrained('transactions');
    });
}

public function down()
{
    Schema::table('journals', function (Blueprint $table) {
        $table->dropForeign(['transaction_id']);
        $table->dropColumn('transaction_id');
    });
}

};
