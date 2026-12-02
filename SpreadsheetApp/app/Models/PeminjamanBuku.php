<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PeminjamanBuku extends Model
{
    protected $table = 'peminjaman_bukus';

    protected $fillable = [
        'gmail_peminjam',
        'nama_peminjam',
        'judul_buku',
        'isbn',
        'pengarang',
        'penerbit',
        'tahun_terbit',
        'cover_url',
        'jumlah_buku',
        'tanggal_pinjam',
        'durasi_hari',
        'tanggal_kembali',
        'catatan',
        'status',
    ];

    protected $casts = [
        'tanggal_pinjam' => 'date',
        'tanggal_kembali' => 'date',
    ];

    /**
     * Sanitize rich-text HTML from the WYSIWYG editor before storing or rendering.
     */
    public static function sanitizeCatatan(?string $raw): ?string
    {
        if ($raw === null) {
            return null;
        }

        $trimmed = trim($raw);
        if ($trimmed === '') {
            return null;
        }

        $allowedTags = (string) config(
            'wysiwyg.allowed_tags',
            '<p><br><strong><b><em><i><u><s><ul><ol><li><a><blockquote>'
        );

        $stripped = strip_tags($trimmed, $allowedTags);

        if (preg_match('/<[a-z\/]/i', $stripped) === 1 && class_exists(\DOMDocument::class)) {
            $previousErrors = libxml_use_internal_errors(true);
            $dom = new \DOMDocument('1.0', 'UTF-8');
            $loaded = $dom->loadHTML(
                '<?xml encoding="utf-8" ?><div id="quill-root">' . $stripped . '</div>',
                LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
            );

            if ($loaded) {
                $root = $dom->getElementById('quill-root');
                if ($root !== null) {
                    $elements = [];
                    foreach ($root->getElementsByTagName('*') as $el) {
                        $elements[] = $el;
                    }

                    foreach ($elements as $el) {
                        $tag = strtolower($el->tagName);
                        $safeHref = null;

                        if ($tag === 'a' && $el->hasAttribute('href')) {
                            $href = trim($el->getAttribute('href'));
                            if (preg_match('/^(https?:\/\/|mailto:)/i', $href) === 1) {
                                $safeHref = $href;
                            }
                        }

                        while ($el->attributes->length > 0) {
                            $el->removeAttributeNode($el->attributes->item(0));
                        }

                        if ($tag === 'a' && $safeHref !== null) {
                            $el->setAttribute('href', $safeHref);
                            $el->setAttribute('target', '_blank');
                            $el->setAttribute('rel', 'noopener noreferrer');
                        }
                    }

                    $clean = '';
                    foreach ($root->childNodes as $child) {
                        $clean .= $dom->saveHTML($child);
                    }
                    $stripped = $clean;
                }
            }

            libxml_clear_errors();
            libxml_use_internal_errors($previousErrors);
        }

        $plain = html_entity_decode(strip_tags($stripped), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $plain = str_replace("\xC2\xA0", ' ', $plain);

        if (trim($plain) === '') {
            return null;
        }

        return trim($stripped);
    }

    /**
     * Return safe HTML for rendering catatan in Blade views.
     */
    public function safeCatatanHtml(): string
    {
        $clean = self::sanitizeCatatan($this->catatan);
        if ($clean === null) {
            return '';
        }

        if ($clean === strip_tags($clean)) {
            return nl2br(e($clean));
        }

        return $clean;
    }

    /**
     * Return clean plain text for spreadsheets or plain summaries.
     */
    public function plainCatatan(): string
    {
        if ($this->catatan === null || trim($this->catatan) === '') {
            return '';
        }

        $withBreaks = preg_replace('/<\/(p|li|blockquote|div|br)\s*>/i', "\n", $this->catatan) ?? $this->catatan;
        $text = html_entity_decode(strip_tags($withBreaks), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = str_replace("\xC2\xA0", ' ', $text);
        $text = preg_replace("/\n{2,}/", "\n", $text) ?? $text;

        return trim($text);
    }
}