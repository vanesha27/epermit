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
        Schema::table('permits', function (Blueprint $table) {
            $table->timestamp('tanggal_approval_spv')->nullable()->after('comment_spv');
            $table->timestamp('tanggal_approval_mnjr')->nullable()->after('comment_mnjr');
            $table->timestamp('tanggal_approval_hse')->nullable()->after('comment_hse');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('permits', function (Blueprint $table) {
            $table->dropColumn('tanggal_approval_spv');
            $table->dropColumn('tanggal_approval_mnjr');
            $table->dropColumn('tanggal_approval_hse');
        });
    }
};
