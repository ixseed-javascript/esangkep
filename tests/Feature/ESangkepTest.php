<?php

namespace Tests\Feature;

use App\Models\ActionItem;
use App\Models\Aspiration;
use App\Models\AspirationCategory;
use App\Models\Decision;
use App\Models\Meeting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ESangkepTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $krama;
    private User $otherKrama;
    private AspirationCategory $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Pengurus Banjar',
            'email' => 'admin@esangkep.test',
            'password' => Hash::make('password'),
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);

        $this->krama = User::create([
            'name' => 'Krama Satu',
            'email' => 'krama@esangkep.test',
            'password' => Hash::make('password'),
            'role' => User::ROLE_KRAMA,
            'is_active' => true,
        ]);

        $this->otherKrama = User::create([
            'name' => 'Krama Dua',
            'email' => 'krama2@esangkep.test',
            'password' => Hash::make('password'),
            'role' => User::ROLE_KRAMA,
            'is_active' => true,
        ]);

        $this->category = AspirationCategory::create([
            'name' => 'Infrastruktur',
            'description' => 'Fasilitas dan jalan banjar.',
        ]);
    }

    public function test_login_redirects_based_on_role(): void
    {
        $this->post('/login', [
            'email' => 'admin@esangkep.test',
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->post('/logout');

        $this->post('/login', [
            'email' => 'krama@esangkep.test',
            'password' => 'password',
        ])->assertRedirect(route('krama.dashboard'));
    }

    public function test_krama_cannot_access_admin_routes(): void
    {
        $this->actingAs($this->krama)
            ->get(route('admin.dashboard'))
            ->assertForbidden();

        $this->actingAs($this->krama)
            ->get(route('admin.members.index'))
            ->assertForbidden();
    }

    public function test_krama_can_submit_aspiration_with_attachment_and_admin_can_review(): void
    {
        Storage::fake('local');

        $response = $this->actingAs($this->krama)->post(route('krama.aspirations.store'), [
            'title' => 'Perbaikan Lampu Gang',
            'category_id' => $this->category->id,
            'description' => 'Lampu gang mati sejak minggu lalu.',
            'visibility' => Aspiration::VISIBILITY_PRIVATE,
            'attachment' => UploadedFile::fake()->create('bukti.pdf', 100, 'application/pdf'),
        ]);

        $aspiration = Aspiration::firstOrFail();
        $response->assertRedirect(route('krama.aspirations.show', $aspiration));
        Storage::disk('local')->assertExists($aspiration->attachment_path);

        // Other krama cannot view private aspiration
        $this->actingAs($this->otherKrama)
            ->get(route('krama.aspirations.show', $aspiration))
            ->assertForbidden();

        // Admin can review and accept
        $this->actingAs($this->admin)->post(route('admin.aspirations.review', $aspiration), [
            'status' => Aspiration::STATUS_ACCEPTED,
            'admin_feedback' => 'Akan segera ditindaklanjuti.',
        ])->assertSessionHasNoErrors();

        $aspiration->refresh();
        $this->assertSame(Aspiration::STATUS_ACCEPTED, $aspiration->status);
        $this->assertFalse($aspiration->isEditableByOwner());
    }

    public function test_meeting_decision_and_historical_progress_updates(): void
    {
        $meeting = Meeting::create([
            'title' => 'Sangkep Rutin',
            'meeting_date' => now()->toDateString(),
            'start_time' => '18:30:00',
            'location' => 'Bale Banjar',
            'meeting_type' => Meeting::TYPE_REGULAR,
            'status' => Meeting::STATUS_UPCOMING,
            'visibility' => Meeting::VISIBILITY_PUBLISHED,
            'created_by' => $this->admin->id,
        ]);

        $this->actingAs($this->admin)->post(route('admin.decisions.store'), [
            'meeting_id' => $meeting->id,
            'title' => 'Pemasangan Lampu Baru',
            'description' => 'Memasang 4 titik lampu.',
            'decision_date' => now()->toDateString(),
            'visibility' => Decision::VISIBILITY_PUBLISHED,
            'responsible_person_id' => $this->krama->id,
            'target_date' => now()->addDays(7)->toDateString(),
            'action_items' => [
                ['title' => 'Pembelian lampu', 'assigned_to' => $this->krama->id, 'due_date' => now()->addDays(3)->toDateString()],
                ['title' => 'Pemasangan tiang', 'assigned_to' => $this->otherKrama->id, 'due_date' => now()->addDays(7)->toDateString()],
            ],
        ])->assertSessionHasNoErrors();

        $decision = Decision::firstOrFail();
        $item1 = $decision->actionItems()->where('assigned_to', $this->krama->id)->firstOrFail();

        // Unassigned krama cannot update item1
        $this->actingAs($this->otherKrama)->post(route('krama.follow-ups.progress.store', $item1), [
            'progress_percentage' => 50,
            'description' => 'Coba ubah tanpa izin',
            'update_date' => now()->toDateString(),
        ])->assertForbidden();

        // Assigned krama submits two progress updates — both preserved historically
        $this->actingAs($this->krama)->post(route('krama.follow-ups.progress.store', $item1), [
            'progress_percentage' => 40,
            'description' => 'Survei toko lampu selesai.',
            'update_date' => now()->toDateString(),
        ])->assertSessionHasNoErrors();

        $this->actingAs($this->krama)->post(route('krama.follow-ups.progress.store', $item1), [
            'progress_percentage' => 100,
            'description' => 'Semua lampu sudah dibeli.',
            'update_date' => now()->toDateString(),
        ])->assertSessionHasNoErrors();

        $item1->refresh();
        $this->assertSame(100, $item1->progress_percentage);
        $this->assertSame(ActionItem::STATUS_COMPLETED, $item1->status);
        $this->assertSame(2, $item1->progressUpdates()->count());

        // Decision average progress = (100 + 0) / 2 = 50%
        $this->assertSame(50, $decision->fresh()->average_progress);
    }

    public function test_internal_meeting_and_decision_are_hidden_from_krama(): void
    {
        $internalMeeting = Meeting::create([
            'title' => 'Rapat Internal Pengurus',
            'meeting_date' => now()->toDateString(),
            'start_time' => '19:00:00',
            'location' => 'Sekretariat',
            'meeting_type' => Meeting::TYPE_SPECIAL,
            'status' => Meeting::STATUS_UPCOMING,
            'visibility' => Meeting::VISIBILITY_INTERNAL,
            'created_by' => $this->admin->id,
        ]);

        $internalDecision = Decision::create([
            'meeting_id' => $internalMeeting->id,
            'title' => 'Keputusan Internal',
            'description' => 'Hanya untuk pengurus.',
            'decision_date' => now()->toDateString(),
            'visibility' => Decision::VISIBILITY_INTERNAL,
            'created_by' => $this->admin->id,
        ]);

        $this->actingAs($this->krama)
            ->get(route('krama.meetings.show', $internalMeeting))
            ->assertForbidden();

        $this->actingAs($this->krama)
            ->get(route('krama.decisions.show', $internalDecision))
            ->assertForbidden();
    }

    public function test_admin_reports_and_csv_export_work(): void
    {
        $inRange = Aspiration::create([
            'user_id' => $this->krama->id,
            'category_id' => $this->category->id,
            'title' => 'Aspirasi Dalam Rentang',
            'description' => 'Deskripsi',
            'visibility' => Aspiration::VISIBILITY_PUBLIC,
            'status' => Aspiration::STATUS_SUBMITTED,
            'created_at' => '2026-01-15 10:00:00',
        ]);

        $outOfRange = Aspiration::create([
            'user_id' => $this->krama->id,
            'category_id' => $this->category->id,
            'title' => 'Aspirasi Luar Rentang',
            'description' => 'Deskripsi',
            'visibility' => Aspiration::VISIBILITY_PUBLIC,
            'status' => Aspiration::STATUS_SUBMITTED,
            'created_at' => '2026-02-15 10:00:00',
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.reports.index', ['from' => '2026-01-01', 'to' => '2026-01-31']))
            ->assertOk();

        $response = $this->actingAs($this->admin)
            ->get(route('admin.reports.export', [
                'type' => 'aspirations',
                'from' => '2026-01-01',
                'to' => '2026-01-31',
            ]))
            ->assertOk();

        $content = $response->streamedContent();
        $this->assertStringContainsString('ID;Judul;Pengusul;Kategori;Status;"Tanggal Pengajuan"', $content);
        $this->assertStringContainsString($inRange->title, $content);
        $this->assertStringNotContainsString($outOfRange->title, $content);
    }
}
