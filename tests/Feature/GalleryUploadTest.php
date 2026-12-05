<?php

namespace Tests\Feature;

use App\Models\{Gallery, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GalleryUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_gallery_detail_shows_photo_and_hides_unpublished_entries(): void
    {
        $gallery = Gallery::create([
            'title' => 'Belajar bersama', 'category' => 'Kegiatan Belajar',
            'description' => "Mengenal huruf.\nBerlatih membaca bersama tutor.",
            'image_path' => 'images/test.jpg', 'is_published' => true,
        ]);
        $this->get(route('public.gallery'))->assertOk()->assertSee(route('public.gallery.show', $gallery));
        $this->get(route('public.gallery.show', $gallery))->assertOk()
            ->assertSee('Buka foto ukuran penuh')->assertSee('Berlatih membaca bersama tutor.')
            ->assertDontSee('Tentang dokumentasi ini');
        $gallery->update(['is_published' => false]);
        $this->get(route('public.gallery.show', $gallery))->assertNotFound();
    }

    public function test_admin_upload_uses_persistent_public_disk_and_respects_publication(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+a7S8AAAAASUVORK5CYII=');
        $this->actingAs($admin)->post(route('admin.galleries.store'), [
            'title' => 'Kegiatan Uji', 'category' => 'Kegiatan Belajar', 'is_published' => '0',
            'image_upload' => UploadedFile::fake()->createWithContent('foto.png', $png),
        ])->assertSessionHasNoErrors()->assertRedirect(route('admin.galleries.index'));
        $gallery = Gallery::firstOrFail();
        Storage::disk('public')->assertExists($gallery->image_path);
        $this->get($gallery->image_url)->assertOk();
        auth()->logout();
        $this->get($gallery->image_url)->assertNotFound();
        $gallery->update(['is_published' => true]);
        $this->get($gallery->image_url)->assertOk()->assertHeader('Content-Type', 'image/png');
    }
}
