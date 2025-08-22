<?php

namespace Tests\Feature;

use App\Models\Permit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UpdatePermitStatusTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_updates_permit_status_to_finished_when_completed()
    {
        // Create a permit with status 1 (on progress) and a past date
        $permit = Permit::create([
            'status_pekerjaan' => 1,
            'tanggal_pekerjaan_selesai' => now()->subDay(),  // Past date, should be considered "completed"
            'tanggal_pekerjaan_mulai' => now()->subWeek(),
        ]);

        // Run the command manually (scheduling update process)
        $this->artisan('permit:update-status')  // This will run the scheduled command manually
             ->assertExitCode(0);  // Assert that the command runs successfully (exit code 0)

        // Reload permit to check if status is updated to 2 (finished)
        $permit->refresh();

        // Assert that status_pekerjaan is now 2 (completed)
        $this->assertEquals(2, $permit->status_pekerjaan);
    }
}
