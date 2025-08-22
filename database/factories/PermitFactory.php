<?php

namespace Database\Factories;

use App\Models\Permit;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PermitFactory extends Factory
{
    protected $model = Permit::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'nama_kontraktor' => $this->faker->company,
            'nama_pemohon' => $this->faker->name,
            'esign' => Str::random(10),
            'email_kontraktor' => $this->faker->companyEmail,
            'nama_supervisor' => $this->faker->name,
            'nama_safetyOfficer' => $this->faker->name,
            'aktivitas' => $this->faker->word,
            'lokasi_site' => $this->faker->city,
            'tanggal_pekerjaan_mulai' => $this->faker->date(),
            'tanggal_pekerjaan_selesai' => $this->faker->date(),
            'tanggal_permohonan' => $this->faker->date(),
            'durasi_pekerjaan' => $this->faker->numberBetween(1, 30),
            'jumlah_pekerja' => $this->faker->numberBetween(5, 20),
            'jsa_validate' => $this->faker->randomElement(['Ya', 'Tidak', 'N/A']),
            'work_safety_hazard' => $this->faker->randomElement(['Ya', 'Tidak', 'N/A']),
            'ensure_safe' => $this->faker->randomElement(['Ya', 'Tidak', 'N/A']),
            'ensure_clean' => $this->faker->randomElement(['Ya', 'Tidak', 'N/A']),
            'msds_availibility' => $this->faker->randomElement(['Ya', 'Tidak', 'N/A']),
            'tools_equipment' => $this->faker->randomElement(['Ya', 'Tidak', 'N/A']),
            'scaffholding_inspect' => $this->faker->randomElement(['Ya', 'Tidak', 'N/A']),
            'operating_lisence' => $this->faker->randomElement(['Ya', 'Tidak', 'N/A']),
            'safety_shoes_cold' => $this->faker->randomElement(['Ya', 'Tidak', 'N/A']),
            'safety_helmet_cold' => $this->faker->randomElement(['Ya', 'Tidak', 'N/A']),
            'safety_vest_cold' => $this->faker->randomElement(['Ya', 'Tidak', 'N/A']),
            'sarung_tangan_cold' => $this->faker->randomElement(['Ya', 'Tidak', 'N/A']),
            'masker_kain_cold' => $this->faker->randomElement(['Ya', 'Tidak', 'N/A']),
            'earmuff_earplug_cold' => $this->faker->randomElement(['Ya', 'Tidak', 'N/A']),
            'first_aid_kit_cold' => $this->faker->randomElement(['Ya', 'Tidak', 'N/A']),
            'safety_shoes_hot' => $this->faker->randomElement(['Ya', 'Tidak', 'N/A']),
            'safety_helmet_hot' => $this->faker->randomElement(['Ya', 'Tidak', 'N/A']),
            'safety_vest_hot' => $this->faker->randomElement(['Ya', 'Tidak', 'N/A']),
            'sarung_tangan_las_hot' => $this->faker->randomElement(['Ya', 'Tidak', 'N/A']),
            'face_shield_hot' => $this->faker->randomElement(['Ya', 'Tidak', 'N/A']),
            'welding_sleeve_hot' => $this->faker->randomElement(['Ya', 'Tidak', 'N/A']),
            'apron_wearpak_hot' => $this->faker->randomElement(['Ya', 'Tidak', 'N/A']),
            'mask_cartridge_respirator_hot' => $this->faker->randomElement(['Ya', 'Tidak', 'N/A']),
            'apar_hot' => $this->faker->randomElement(['Ya', 'Tidak', 'N/A']),
            'earmuff_earplug_hot' => $this->faker->randomElement(['Ya', 'Tidak', 'N/A']),
            'first_aid_kit_hot' => $this->faker->randomElement(['Ya', 'Tidak', 'N/A']),
        ];
    }
}