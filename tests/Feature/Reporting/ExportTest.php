<?php

namespace Tests\Feature\Reporting;

use App\Models\ReportExport;
use App\Models\User;
use App\Models\Visitor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_pdf_export_creates_a_report_export_record_and_file(): void
    {
        Storage::fake('local');

        $admin = User::factory()->admin()->create();
        Visitor::factory()->count(2)->create(['first_visit_date' => now()]);

        $response = $this->actingAs($admin)->get(route('admin.reports.export', 'pdf').'?range=month');

        $response->assertOk();
        $this->assertDatabaseCount('report_exports', 1);

        $export = ReportExport::first();
        $this->assertSame('pdf', $export->type);
        Storage::disk('local')->assertExists($export->file_path);
    }

    public function test_csv_export_creates_a_report_export_record(): void
    {
        Storage::fake('local');

        $admin = User::factory()->admin()->create();
        Visitor::factory()->create(['first_visit_date' => now()]);

        $response = $this->actingAs($admin)->get(route('admin.reports.export', 'csv').'?range=month');

        $response->assertOk();
        $this->assertDatabaseHas('report_exports', ['type' => 'csv']);
    }
}
