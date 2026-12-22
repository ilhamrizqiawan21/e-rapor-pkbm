<?php

namespace Tests\Feature;

use App\Models\AcademicClass;
use App\Models\Enrollment;
use App\Models\ReportCard;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ClientFacingErrorTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['erapor.seed_demo_data' => true]);
        $this->seed(DatabaseSeeder::class);
    }

    #[DataProvider('readOnlyRoles')]
    public function test_read_only_roles_do_not_see_admin_only_actions(string $username): void
    {
        $this->actingAs(User::query()->where('username', $username)->firstOrFail());
        $enrollment = Enrollment::query()->where('enrollment_status', 'ACTIVE')->firstOrFail();

        $this->get(route('admin.buku-induk.show', $enrollment->student_id))->assertOk()
            ->assertDontSee(route('admin.students.edit', $enrollment->student_id));
        $this->get(route('admin.academic-classes.enrollments.index', $enrollment->class_id))->assertOk()
            ->assertDontSee(route('admin.academic-classes.enrollments.create', $enrollment->class_id));
        $this->get(route('admin.enrollments.show', $enrollment))->assertOk()
            ->assertDontSee(route('admin.enrollments.transfers.create', $enrollment))
            ->assertDontSee('Keluarkan dari kelas');
    }

    /** @return array<string, array{string}> */
    public static function readOnlyRoles(): array
    {
        return ['guru' => ['guru'], 'kepsek' => ['kepsek']];
    }

    public function test_headmaster_cannot_see_document_number_submit_button(): void
    {
        $this->actingAs(User::query()->where('username', 'kepsek')->firstOrFail());
        $reportCard = ReportCard::query()->where('status', 'DRAFT')->firstOrFail();

        $this->get(route('admin.report-cards.identity.edit', $reportCard))->assertOk()
            ->assertDontSee('Simpan nomor dokumen');
    }

    public function test_rejected_process_shows_a_readable_reason(): void
    {
        $this->actingAs(User::query()->where('username', 'admin')->firstOrFail());

        $this->delete(route('admin.academic-classes.destroy', AcademicClass::query()->where('status', 'ACTIVE')->firstOrFail()))
            ->assertStatus(422)
            ->assertSee('Proses tidak dapat dilanjutkan')
            ->assertSee('Nonaktifkan kelas untuk mempertahankan histori.');
    }

    public function test_validation_messages_are_translated(): void
    {
        $this->app->setLocale('id');

        $this->assertSame('Nama wajib diisi.', __('validation.required', ['attribute' => 'nama']));
        $this->assertSame('Username/email atau kata sandi tidak sesuai.', __('auth.failed'));
    }
}
