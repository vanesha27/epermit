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
        Schema::create('permits', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kontraktor');
            $table->string('nama_pemohon');
            $table->string('esign');
            $table->string('email_kontraktor');
            $table->string('nama_supervisor');
            $table->string('nama_safetyOfficer');
            $table->string('aktivitas');
            $table->string('lokasi_site');
            $table->date('tanggal_pekerjaan_mulai')->nullable();
            $table->date('tanggal_pekerjaan_selesai')->nullable();
            $table->date('tanggal_permohonan')->nullable();
            $table->integer('durasi_pekerjaan')->nullable();
            $table->integer('jumlah_pekerja');
            $table->enum('jsa_validate', ['Ya', 'Tidak', 'N/A']);
            $table->string('lampiran_jsa')->nullable();
            $table->enum('work_safety_hazard', ['Ya', 'Tidak', 'N/A']);
            $table->enum('ensure_safe', ['Ya', 'Tidak', 'N/A']);
            $table->enum('ensure_clean', ['Ya', 'Tidak', 'N/A']);
            $table->enum('msds_availibility', ['Ya', 'Tidak', 'N/A']);
            $table->string('lampiran_msds')->nullable();
            $table->enum('tools_equipment', ['Ya', 'Tidak', 'N/A']);
            $table->string('lampiran_tools')->nullable();
            $table->string('lampiran_pemeriksaan_tools')->nullable();
            $table->enum('scaffholding_inspect', ['Ya', 'Tidak', 'N/A']);
            $table->string('lampiran_scaffholding')->nullable();
            $table->enum('operating_lisence', ['Ya', 'Tidak', 'N/A']);
            $table->string('lampiran_lisence')->nullable();
            $table->enum('safety_shoes_cold', ['Ya', 'Tidak', 'N/A'])->nullable();
            $table->enum('safety_helmet_cold', ['Ya', 'Tidak', 'N/A'])->nullable();
            $table->enum('safety_vest_cold', ['Ya', 'Tidak', 'N/A'])->nullable();
            $table->enum('sarung_tangan_cold', ['Ya', 'Tidak', 'N/A'])->nullable();
            $table->enum('masker_kain_cold', ['Ya', 'Tidak', 'N/A'])->nullable();
            $table->enum('earmuff_earplug_cold', ['Ya', 'Tidak', 'N/A'])->nullable();
            $table->enum('first_aid_kit_cold', ['Ya', 'Tidak', 'N/A'])->nullable();
            $table->enum('safety_shoes_hot', ['Ya', 'Tidak', 'N/A'])->nullable();
            $table->enum('safety_helmet_hot', ['Ya', 'Tidak', 'N/A'])->nullable();
            $table->enum('safety_vest_hot', ['Ya', 'Tidak', 'N/A'])->nullable();
            $table->enum('sarung_tangan_las_hot', ['Ya', 'Tidak', 'N/A'])->nullable();
            $table->enum('face_shield_hot', ['Ya', 'Tidak', 'N/A'])->nullable();
            $table->enum('welding_sleeve_hot', ['Ya', 'Tidak', 'N/A'])->nullable();
            $table->enum('apron_wearpak_hot', ['Ya', 'Tidak', 'N/A'])->nullable();
            $table->enum('mask_cartridge_respirator_hot', ['Ya', 'Tidak', 'N/A'])->nullable();
            $table->enum('apar_hot', ['Ya', 'Tidak', 'N/A'])->nullable();
            $table->enum('earmuff_earplug_hot', ['Ya', 'Tidak', 'N/A'])->nullable();
            $table->enum('first_aid_kit_hot', ['Ya', 'Tidak', 'N/A'])->nullable();
            $table->enum('safety_shoes_height', ['Ya', 'Tidak', 'N/A'])->nullable();
            $table->enum('safety_helmet_chin_strap_height', ['Ya', 'Tidak', 'N/A'])->nullable();
            $table->enum('safety_vest_height', ['Ya', 'Tidak', 'N/A'])->nullable();
            $table->enum('sarung_tangan_height', ['Ya', 'Tidak', 'N/A'])->nullable();
            $table->enum('safety_glasses_height', ['Ya', 'Tidak', 'N/A'])->nullable();
            $table->enum('masker_kain_height', ['Ya', 'Tidak', 'N/A'])->nullable();
            $table->enum('full_body_harness_height', ['Ya', 'Tidak', 'N/A'])->nullable();
            $table->enum('tangga_height', ['Ya', 'Tidak', 'N/A'])->nullable();
            $table->enum('scaffholding_height', ['Ya', 'Tidak', 'N/A'])->nullable();
            $table->enum('life_line_height', ['Ya', 'Tidak', 'N/A'])->nullable();
            $table->enum('first_aid_kit_height', ['Ya', 'Tidak', 'N/A'])->nullable();
            $table->enum('safety_shoes_lifting', ['Ya', 'Tidak', 'N/A'])->nullable();
            $table->enum('safety_helmet_lifting', ['Ya', 'Tidak', 'N/A'])->nullable();
            $table->enum('safety_vest_lifting', ['Ya', 'Tidak', 'N/A'])->nullable();
            $table->enum('sarung_tangan_lifting', ['Ya', 'Tidak', 'N/A'])->nullable();
            $table->enum('masker_kain_lifting', ['Ya', 'Tidak', 'N/A'])->nullable();
            $table->enum('safety_line_lifting', ['Ya', 'Tidak', 'N/A'])->nullable();
            $table->enum('signal_flag_lifting', ['Ya', 'Tidak', 'N/A'])->nullable();
            $table->enum('first_aid_kit_lifting', ['Ya', 'Tidak', 'N/A'])->nullable();
            $table->string('lampiran_lifting_plan')->nullable();
            $table->enum('safety_shoes_confine', ['Ya', 'Tidak', 'N/A'])->nullable();
            $table->enum('safety_helmet_chin_strap_confine', ['Ya', 'Tidak', 'N/A'])->nullable();
            $table->enum('safety_vest_confine', ['Ya', 'Tidak', 'N/A'])->nullable();
            $table->enum('sarung_tangan_karet_confine', ['Ya', 'Tidak', 'N/A'])->nullable();
            $table->enum('scba', ['Ya', 'Tidak', 'N/A'])->nullable();
            $table->enum('full_body_harness_confine', ['Ya', 'Tidak', 'N/A'])->nullable();
            $table->enum('life_line_confine', ['Ya', 'Tidak', 'N/A'])->nullable();
            $table->enum('wearpak_confine', ['Ya', 'Tidak', 'N/A'])->nullable();
            $table->enum('first_aid_kit_confine', ['Ya', 'Tidak', 'N/A'])->nullable();
            $table->string('supervisor_area');
            $table->string('email_supervisor_area');
            $table->string('manager_area');
            $table->string('email_manager_area');
            $table->string('hse');
            $table->string('email_hse');
            $table->string('email_respondent');
            // Adding the new columns
            $table->string('comment_hse', 255)->nullable();
            $table->string('comment_spv', 255)->nullable();
            $table->string('comment_mnjr', 255)->nullable();
            $table->integer('status_hse')->default(0);
            $table->integer('status_spv')->default(0);
            $table->integer('status_mnjr')->default(0);
            $table->integer('status_pekerjaan')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('permits');
    }
};
