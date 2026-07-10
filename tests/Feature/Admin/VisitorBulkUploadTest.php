<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use App\Models\Visitor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class VisitorBulkUploadTest extends TestCase
{
    use RefreshDatabase;

    private function csvUpload(string $contents): UploadedFile
    {
        $path = tempnam(sys_get_temp_dir(), 'import').'.csv';
        file_put_contents($path, $contents);

        return new UploadedFile($path, 'import.csv', 'text/csv', null, true);
    }

    public function test_valid_rows_are_imported_and_officer_resolved_by_email(): void
    {
        $admin = User::factory()->admin()->create();
        $officer = User::factory()->officer()->create(['email' => 'officer@fota.church']);

        $csv = "first_name,last_name,phone,email,address,first_visit_date,is_first_timer,officer_email,fota_interest,notes\n"
            ."Tunde,Balogun,07011112222,tunde@example.com,Lagos,2026-07-01,yes,officer@fota.church,yes,Imported\n";

        $response = $this->actingAs($admin)->post(route('admin.visitors.bulk-upload'), [
            'file' => $this->csvUpload($csv),
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('visitors', [
            'phone' => '07011112222',
            'assigned_officer_id' => $officer->id,
            'is_first_timer' => true,
            'fota_interest' => true,
        ]);
    }

    public function test_duplicate_phone_is_skipped_not_overwritten(): void
    {
        $admin = User::factory()->admin()->create();
        Visitor::factory()->create(['phone' => '07011112222', 'first_name' => 'Original']);

        $csv = "first_name,last_name,phone,email,address,first_visit_date,is_first_timer,officer_email,fota_interest,notes\n"
            ."Duplicate,Row,07011112222,,,2026-07-01,,,,\n";

        $this->actingAs($admin)->post(route('admin.visitors.bulk-upload'), [
            'file' => $this->csvUpload($csv),
        ]);

        $this->assertDatabaseHas('visitors', ['phone' => '07011112222', 'first_name' => 'Original']);
        $this->assertDatabaseMissing('visitors', ['phone' => '07011112222', 'first_name' => 'Duplicate']);
    }

    public function test_row_missing_required_field_is_reported_as_a_failure_without_blocking_others(): void
    {
        $admin = User::factory()->admin()->create();

        $csv = "first_name,last_name,phone,email,address,first_visit_date,is_first_timer,officer_email,fota_interest,notes\n"
            .",MissingFirstName,07055556666,,,2026-07-01,,,,\n"
            ."Valid,Row,07099998888,,,2026-07-01,,,,\n";

        $this->actingAs($admin)->post(route('admin.visitors.bulk-upload'), [
            'file' => $this->csvUpload($csv),
        ]);

        $this->assertDatabaseHas('visitors', ['phone' => '07099998888']);
        $this->assertDatabaseMissing('visitors', ['phone' => '07055556666']);
    }

    public function test_officer_cannot_access_bulk_upload(): void
    {
        $officer = User::factory()->officer()->create();

        $response = $this->actingAs($officer)->get(route('admin.visitors.bulk-upload.form'));

        $response->assertForbidden();
    }
}
