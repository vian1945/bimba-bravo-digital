<?php

namespace Tests\Feature;

use App\Models\BimbaClass;
use App\Models\Invoice;
use App\Models\Program;
use App\Models\Schedule;
use App\Models\Setting;
use App\Models\Student;
use App\Models\Tutor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BimbaInformationTest extends TestCase
{
    use RefreshDatabase;

    public function test_seed_contains_only_confirmed_records_and_can_be_repeated(): void
    {
        $this->seed();
        Setting::set('institution_phone', '0211234567');
        $this->seed();

        $this->assertDatabaseCount('programs', 2);
        $this->assertDatabaseCount('classes', 7);
        $this->assertDatabaseCount('schedules', 21);
        $this->assertDatabaseCount('products', 4);
        $this->assertDatabaseCount('subjects', 7);
        $this->assertDatabaseCount('users', 0);
        $this->assertSame('0211234567', Setting::get('institution_phone'));
        $this->assertEquals(135000, Program::first()->monthly_fee);
        $this->assertSame(0, Schedule::whereNotNull('tutor_id')->count());
    }

    public function test_each_group_has_the_exact_three_sessions_from_the_partner(): void
    {
        $this->seed();
        $expected = [
            'Calistung' => ['13:00', '13:00', '10:00'],
            'Kelas 1' => ['13:00', '13:00', '11:00'],
            'Kelas 2' => ['13:00', '14:00', '10:00'],
            'Kelas 3' => ['13:00', '13:00', '11:00'],
            'Kelas 4' => ['13:00', '15:00', '11:00'],
            'Kelas 5' => ['15:00', '12:00', '12:00'],
            'Kelas 6' => ['15:00', '14:00', '13:00'],
        ];
        foreach ($expected as $group => $starts) {
            $class = BimbaClass::where('name', $group)->firstOrFail();
            $schedules = Schedule::where('class_id', $class->id)->chronological()->get();
            $this->assertSame(['Jumat', 'Sabtu', 'Minggu'], $schedules->pluck('day_of_week')->all());
            $this->assertSame($starts, $schedules->map(fn ($s) => substr($s->start_time, 0, 5))->all());
            foreach ($schedules as $schedule) {
                $this->assertSame(3600, strtotime($schedule->end_time) - strtotime($schedule->start_time));
            }
        }
    }

    public function test_partner_program_update_applies_fees_and_subjects_without_changing_class_times(): void
    {
        $this->seed();
        $times = Schedule::orderBy('id')->get(['id', 'start_time', 'end_time'])->toArray();
        $this->seed(\Database\Seeders\PartnerProgramSeeder::class);
        $this->assertSame(2, Program::where('is_active', true)->count());
        $this->assertSame(2, Program::where('monthly_fee', 135000)->count());
        $this->assertSame($times, Schedule::orderBy('id')->get(['id', 'start_time', 'end_time'])->toArray());
        $this->assertSame(2, Schedule::where('day_of_week', 'Sabtu')->where('subject', 'Bahasa Indonesia')
            ->whereHas('bimbaClass', fn ($query) => $query->whereIn('name', ['Kelas 1', 'Kelas 2']))->count());
        $this->assertSame(4, Schedule::where('day_of_week', 'Sabtu')->where('subject', 'Bahasa Indonesia dan IPAS')->count());
        $this->get('/')->assertOk()->assertSee('Rp 135.000');
    }

    public function test_public_pages_render_real_contacts_and_unknown_prices(): void
    {
        $this->seed();
        foreach (['/', '/tentang', '/program', '/program/calistung', '/jadwal', '/kontak', '/produk', '/produk/modul-pembelajaran', '/tutor', '/galeri'] as $url) {
            $this->get($url)->assertOk()
                ->assertSee('bimbabravo22@gmail.com')
                ->assertSee('https://www.tiktok.com/@bimba_bravo', false)
                ->assertDontSee('Rawamangun')
                ->assertDontSee('6281234567890')
                ->assertDontSee('98%');
        }
        $this->get('/program/calistung')->assertSee('Rp 135.000')->assertSee('Rp 100.000')->assertDontSee('Gratis');
        $this->get('/jadwal?day=Minggu')->assertOk()->assertSee('10:00 - 11:00 WIB');
        $this->get('/jadwal?day=Minggu')->assertViewHas('schedules', fn ($items) => $items->count() === 7 && $items->every(fn ($s) => $s->day_of_week === 'Minggu'));
    }

    public function test_admin_settings_update_public_contact_and_disable_announcement(): void
    {
        $this->seed();
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->post('/admin/settings', [
            'institution_name' => 'Bimba Bravo',
            'institution_email' => 'bimbabravo22@gmail.com',
            'institution_address' => 'Alamat dari admin',
            'institution_whatsapp' => '081299998888',
            'announcement_active' => '0',
        ])->assertSessionHasNoErrors();
        $this->get('/kontak')->assertOk()->assertSee('Alamat dari admin')->assertSee('https://wa.me/628129999888', false);
        $this->get('/')->assertDontSee(config('bimba.profile.announcement_text'));
        $this->actingAs($admin)->post('/admin/settings', [
            'institution_name' => 'Bimba Bravo',
            'institution_email' => 'bimbabravo22@gmail.com',
            'social_instagram' => 'javascript:alert(1)',
            'announcement_active' => '0',
        ])->assertSessionHasErrors('social_instagram');
    }

    public function test_unconfirmed_product_price_cannot_create_an_invoice(): void
    {
        $this->seed();
        $this->actingAs(User::factory()->create(['role' => 'parent']))
            ->from('/produk/modul-pembelajaran')->post('/produk/modul-pembelajaran/beli')
            ->assertRedirect('/produk/modul-pembelajaran')->assertSessionHas('warning');
        $this->assertSame(0, Invoice::count());
    }

    public function test_registration_with_unknown_fees_does_not_issue_an_invoice(): void
    {
        $this->seed();
        Program::query()->update(['registration_fee' => null, 'monthly_fee' => null]);
        $parent = User::factory()->create();
        $this->actingAs($parent)->post('/daftar', [
            'parent_name' => $parent->name, 'parent_email' => $parent->email,
            'parent_phone' => '081299998888', 'parent_address' => 'Alamat orang tua',
            'program_id' => Program::first()->id, 'full_name' => 'Anak Pengujian',
            'gender' => 'P', 'birth_date' => '2020-01-01', 'learning_mode' => 'offline',
        ])->assertSessionHasNoErrors()->assertRedirect();
        $this->assertDatabaseCount('students', 1);
        $this->assertDatabaseCount('invoices', 0);
        $this->get('/daftar')->assertOk()->assertSee('Hubungi admin');
    }

    public function test_parent_only_sees_schedules_for_their_childs_class(): void
    {
        $this->seed();
        $parent = User::factory()->create();
        $class = BimbaClass::where('name', 'Kelas 2')->firstOrFail();
        Student::create([
            'parent_id' => $parent->id, 'program_id' => $class->program_id, 'class_id' => $class->id,
            'registration_number' => 'TEST-001', 'full_name' => 'Anak Pengujian',
            'gender' => 'L', 'birth_date' => '2018-01-01', 'status' => 'active',
        ]);
        $this->actingAs($parent)->get(route('parent.schedules.index'))->assertOk()
            ->assertViewHas('schedules', fn ($items) => $items->count() === 3 && $items->every(fn ($s) => $s->class_id === $class->id));
    }

    public function test_tutor_conflicts_are_checked_on_create_and_update_but_adjacent_sessions_are_allowed(): void
    {
        $this->seed();
        $admin = User::factory()->create(['role' => 'admin']);
        $tutor = Tutor::create(['user_id' => User::factory()->create(['role' => 'tutor'])->id, 'nip' => 'TEST-1']);
        $data = [
            'program_id' => Program::first()->id,
            'tutor_id' => $tutor->id,
            'day_of_week' => 'Jumat',
            'start_time' => '13:00', 'end_time' => '14:00',
            'subject' => 'Tes', 'learning_mode' => 'offline', 'is_published' => '1',
        ];
        $existing = Schedule::create($data);
        $this->actingAs($admin)->post('/admin/schedules', array_replace($data, ['start_time' => '12:00', 'end_time' => '15:00']))
            ->assertSessionHas('error');
        $this->post('/admin/schedules', array_replace($data, ['start_time' => '14:00', 'end_time' => '15:00']))
            ->assertRedirect('/admin/schedules')->assertSessionHasNoErrors();
        $second = Schedule::latest('id')->first();
        $this->put('/admin/schedules/'.$second->id, $data)->assertSessionHas('error');
        $this->assertSame('14:00', substr($second->fresh()->start_time, 0, 5));
        $this->put('/admin/schedules/'.$existing->id, $data)->assertSessionHasNoErrors();
    }
}
