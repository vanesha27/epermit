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
        Schema::create('action_histories', function (Blueprint $table) {
            $table->id();
            $table->string('user_name'); // nama lengkap user
            $table->string('action'); // aksi singkat (ex: Create Permit)
            $table->text('description')->nullable(); // deskripsi lengkap
            $table->string('module')->nullable(); // modul apa (ex: Permit, User)
            $table->timestamp('created_at')->useCurrent(); // waktu aksi
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::dropIfExists('action_histories');
    }
};
