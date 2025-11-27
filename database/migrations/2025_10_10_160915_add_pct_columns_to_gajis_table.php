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
    Schema::table('gajis', function (Blueprint $table) {
    $table->integer('pct_living')->default(40);
    $table->integer('pct_playing')->default(30);
    $table->integer('pct_saving')->default(30);
});

}

public function down(): void
{
    Schema::table('gajis', function (Blueprint $table) {
        $table->dropColumn(['pct_living', 'pct_playing', 'pct_saving']);
    });
}

};
