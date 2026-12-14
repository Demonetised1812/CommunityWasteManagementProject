<?php

namespace Tests\Feature;

use App\Enums\ReportStatus;
use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class WasteReportTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
    }

    public function test_a_resident_can_submit_a_report_with_a_photo(): void
    {
        $resident = User::factory()->create();

        $response = $this->actingAs($resident)->post(route('report.store'), [
            'category' => 'illegal_dumping',
            'block_number' => 3,
            'location_detail' => 'Back lane behind house 12',
            'description' => 'Renovation debris dumped in the back lane.',
            'photos' => [UploadedFile::fake()->image('dumping.jpg')],
            'photo_consent' => '1',
        ]);

        $report = Report::sole();
        $response->assertRedirect(route('report.show', $report));

        $this->assertSame(ReportStatus::Pending, $report->status);
        $this->assertTrue($report->user->is($resident));
        $this->assertCount(1, $report->photos);
        $this->assertCount(1, $report->statusUpdates);
        Storage::disk('local')->assertExists($report->photos->first()->photo_path);
    }

    public function test_photos_require_the_privacy_confirmation(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('report.store'), [
                'category' => 'overflowing_bin',
                'block_number' => 1,
                'description' => 'Bins are overflowing again.',
                'photos' => [UploadedFile::fake()->image('bin.jpg')],
            ])
            ->assertSessionHasErrors('photo_consent');

        $this->assertDatabaseCount('reports', 0);
    }

    public function test_a_report_without_photos_does_not_need_the_confirmation(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('report.store'), [
                'category' => 'overflowing_bin',
                'block_number' => 1,
                'description' => 'Bins are overflowing again.',
            ])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseCount('reports', 1);
    }

    public function test_a_cleaner_updates_a_ticket_and_the_resident_sees_the_latest_status(): void
    {
        $resident = User::factory()->create();
        $cleaner = User::factory()->cleaner()->create(['name' => 'Rahim Osman']);
        $report = Report::factory()->for($resident)->create();

        $this->actingAs($cleaner)
            ->patch(route('report.status', $report), ['status' => 'in_progress', 'note' => 'Crew on the way.'])
            ->assertSessionHasNoErrors();

        $this->actingAs($cleaner)
            ->patch(route('report.status', $report), ['status' => 'resolved', 'note' => 'Area cleared.'])
            ->assertSessionHasNoErrors();

        $report->refresh();
        $this->assertSame(ReportStatus::Resolved, $report->status);
        $this->assertNotNull($report->resolved_at);
        $this->assertTrue($report->assignee->is($cleaner));

        $this->actingAs($resident)
            ->get(route('report.show', $report))
            ->assertOk()
            ->assertSee('Resolved')
            ->assertSee('Area cleared.')
            ->assertSee('Rahim Osman');
    }

    public function test_residents_cannot_change_a_report_status(): void
    {
        $resident = User::factory()->create();
        $report = Report::factory()->for($resident)->create();

        $this->actingAs($resident)
            ->patch(route('report.status', $report), ['status' => 'resolved'])
            ->assertForbidden();

        $this->assertSame(ReportStatus::Pending, $report->fresh()->status);
    }

    public function test_residents_only_see_their_own_reports_and_photos(): void
    {
        $owner = User::factory()->create();
        $neighbour = User::factory()->create();
        $report = Report::factory()->for($owner)->create(['description' => 'Owner only report text']);
        $photo = $report->photos()->create(['photo_path' => UploadedFile::fake()->image('a.jpg')->store('uploads/reports/'.$report->id, 'local')]);

        $this->actingAs($neighbour)->get(route('report.show', $report))->assertForbidden();
        $this->actingAs($neighbour)->get(route('photos.report', $photo))->assertForbidden();
        $this->actingAs($neighbour)->get(route('report.index'))->assertDontSee('Owner only report text');

        $this->actingAs($owner)->get(route('photos.report', $photo))->assertOk();
        $this->actingAs(User::factory()->cleaner()->create())->get(route('photos.report', $photo))->assertOk();
    }

    public function test_cleaners_see_the_whole_queue_and_can_filter_it(): void
    {
        Report::factory()->create(['description' => 'Pending report one']);
        Report::factory()->resolved()->create(['description' => 'Resolved report two']);

        $this->actingAs(User::factory()->cleaner()->create())
            ->get(route('report.index', ['status' => 'pending']))
            ->assertOk()
            ->assertSee('Pending report one')
            ->assertDontSee('Resolved report two');
    }

    public function test_a_resident_can_withdraw_a_pending_report_only(): void
    {
        $resident = User::factory()->create();
        $pending = Report::factory()->for($resident)->create();
        $inProgress = Report::factory()->for($resident)->inProgress()->create();

        $this->actingAs($resident)->delete(route('report.destroy', $inProgress))->assertForbidden();
        $this->actingAs($resident)->delete(route('report.destroy', $pending))->assertRedirect(route('report.index'));

        $this->assertModelMissing($pending);
        $this->assertModelExists($inProgress);
    }
}
