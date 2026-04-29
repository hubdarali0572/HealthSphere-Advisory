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
        Schema::table('user_subscriptions', function (Blueprint $table) {
                 $table->string('ziina_id')->nullable()->unique();
                  $table->enum('status', ['pending', 'active', 'inactive', 'cancelled'])
                  ->default('pending')
                  ->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_subscriptions', function (Blueprint $table) {
              $table->dropColumn('ziina_id');
               $table->enum('status', ['active', 'inactive', 'cancelled'])
                  ->default('active')
                  ->change();
        });
    }
};
