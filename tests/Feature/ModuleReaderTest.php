<?php

namespace Tests\Feature;

use App\Models\{LearningMaterial, Program, Student, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use ZipArchive;

class ModuleReaderTest extends TestCase
{
    use RefreshDatabase;

    private ?string $fixture = null;

    protected function tearDown(): void
    {
        if ($this->fixture && is_file($this->fixture)) {
            unlink($this->fixture);
        }
        parent::tearDown();
    }

    public function test_reader_pages_require_authorized_active_student(): void
    {
        $this->seed();
        $path = storage_path('app/private/modul-99.zip');
        $this->assertFileDoesNotExist($path);
        $zip = new ZipArchive;
        $this->assertTrue($zip->open($path, ZipArchive::CREATE));
        $this->fixture = $path;
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+a7S8AAAAASUVORK5CYII=');
        $zip->addFromString('halaman-002.png', $png);
        $zip->addFromString('halaman-001.png', $png);
        $zip->addFromString('../private.txt', 'Never serve this');
        $zip->close();
        $program = Program::where('slug', 'calistung')->firstOrFail();
        $material = LearningMaterial::create(['program_id' => $program->id, 'title' => 'Baca Uji', 'slug' => 'baca-uji', 'subject' => 'Membaca', 'category' => 'modul', 'file_path' => 'modul-99.zip', 'is_published' => true]);
        $url = route('materials.read', $material);
        $image = route('materials.page', ['material' => $material, 'page' => 1]);
        $this->get($url)->assertRedirect(route('login'));
        $parent = User::factory()->create(['role' => 'parent', 'is_active' => true]);
        $this->actingAs($parent)->get($url)->assertForbidden();
        $this->get($image)->assertForbidden();
        $student = Student::create(['parent_id' => $parent->id, 'program_id' => $program->id, 'full_name' => 'Siswa Uji', 'registration_number' => 'READER-TEST', 'status' => 'pending', 'learning_mode' => 'offline']);
        $this->get($url)->assertForbidden();
        $student->update(['status' => 'active']);
        $this->get($url)->assertOk()->assertSee('Halaman 1 / 2')->assertDontSee('Never serve this');
        $this->get($image)->assertOk()->assertHeader('Content-Type', 'image/png')->assertContent($png);
        $this->get($url.'?page=3')->assertNotFound();
        $this->get(route('materials.page', ['material' => $material, 'page' => 3]))->assertNotFound();
        $material->update(['is_published' => false]);
        $this->get($image)->assertForbidden();
    }
}
