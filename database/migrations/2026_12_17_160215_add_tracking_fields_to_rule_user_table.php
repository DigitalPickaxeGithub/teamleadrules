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
        Schema::table('rule_user', function (Blueprint $table) {
            $table->date('due_date')->nullable()->after('rule_id');
            $table->text('notes')->nullable()->after('due_date');
        });
    }

    public function down(): void
    {
        Schema::table('rule_user', function (Blueprint $table) {
            $table->dropColumn(['due_date', 'notes']);
        });
    }
};
