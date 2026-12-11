<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HNews extends Model
{
    protected $table = 'hnews';

    protected $fillable = [
        'notice','link','type'
    ];

    // The hnews table has created_at / updated_at, so new notices get a date (shown in the date box on the site).
    // Notices added before 2026-12-11 have no date; lists sort by id (newest added first) for that reason.

    /*
     | The admin types notices in a plain text box (no editor toolbar, since 2026-12-11).
     | fromPlain(): typed text -> safe HTML for the `notice` column (special characters escaped, line breaks kept),
     |              so the site keeps showing it with {!! !!} as before.
     | plainText(): stored text (older notices are HTML from the old editor) -> plain text for the edit box.
     */
    public static function fromPlain(?string $text): string
    {
        $text = trim(str_replace(["\r\n", "\r"], "\n", (string) $text));
        return nl2br(e($text), false);
    }

    public function plainText(): string
    {
        $html = (string) $this->notice;
        $html = preg_replace('/<li[^>]*>/i', '• ', $html);
        $html = preg_replace('#<br\s*/?>\n?|</(p|div|li|h[1-6]|ul|ol)>#i', "\n", $html);
        $text = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = preg_replace("/[ \t]+\n/", "\n", $text);
        return trim(preg_replace("/\n{3,}/", "\n\n", $text));
    }
}