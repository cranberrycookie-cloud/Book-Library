<?php

namespace Tests\Feature;

use App\Models\PeminjamanBuku;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WysiwygCatatanTest extends TestCase
{
    use RefreshDatabase;

    public function test_sanitize_catatan_strips_xss_and_preserves_safe_formatting(): void
    {
        $dirty = '<p><strong>Pinjam</strong> untuk <em>skripsi</em></p><script>alert(1)</script><p onclick="steal()"><a href="javascript:alert(2)">Bad</a> <a href="https://example.com/ref" onclick="evil()">Ref</a></p>';

        $clean = PeminjamanBuku::sanitizeCatatan($dirty);

        $this->assertNotNull($clean);
        $this->assertStringContainsString('<strong>Pinjam</strong>', $clean);
        $this->assertStringContainsString('<em>skripsi</em>', $clean);
        $this->assertStringNotContainsString('<script', $clean);
        $this->assertStringNotContainsString('onclick', $clean);
        $this->assertStringNotContainsString('javascript:', $clean);
        $this->assertStringContainsString('href="https://example.com/ref"', $clean);
        $this->assertStringContainsString('rel="noopener noreferrer"', $clean);
    }

    public function test_sanitize_catatan_treats_empty_quill_markup_as_null(): void
    {
        $this->assertNull(PeminjamanBuku::sanitizeCatatan('<p><br></p>'));
        $this->assertNull(PeminjamanBuku::sanitizeCatatan('<p>&nbsp;</p>'));
        $this->assertNull(PeminjamanBuku::sanitizeCatatan('   '));
        $this->assertNull(PeminjamanBuku::sanitizeCatatan(null));
    }

    public function test_borrow_route_accepts_long_rich_text_catatan(): void
    {
        $longText = '<p>' . str_repeat('Catatan penting untuk referensi tugas akhir. ', 15) . '</p>';

        $response = $this->withSession([
            'user_gmail' => 'mahasiswa@gmail.com',
            'user_name' => 'Mahasiswa Uji',
        ])->post(route('booklibrary.borrow.store'), [
            'nama_peminjam' => 'Mahasiswa Uji',
            'judul_buku' => 'Clean Code',
            'jumlah_buku' => 1,
            'tanggal_pinjam' => '2026-12-02',
            'durasi_hari' => 7,
            'catatan' => $longText,
        ]);

        $response->assertRedirect(route('booklibrary.index'));

        $loan = PeminjamanBuku::first();
        $this->assertNotNull($loan);
        $this->assertGreaterThan(255, strlen((string) $loan->catatan));
        $this->assertStringContainsString('Catatan penting', $loan->plainCatatan());
    }

    public function test_index_renders_quill_editor_when_enabled(): void
    {
        config()->set('wysiwyg.enabled', true);
        config()->set('wysiwyg.driver', 'quill');

        $response = $this->get(route('booklibrary.index'));

        $response->assertStatus(200);
        $response->assertSee('borrowNoteEditor', false);
        $response->assertSee('quill.snow.css', false);
    }
}
