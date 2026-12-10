<?php

namespace App\Support;

use Illuminate\Support\HtmlString;

/**
 * Renders the tiny markup used in config/seo_content.php:
 *   [anchor](/relative/path)  -> internal link
 *   **bold**                  -> <strong>
 * Everything else is HTML-escaped. Only site-relative paths are linked, so the
 * config can never inject an external or javascript: URL.
 */
class SeoText
{
    private const LINK = '/\[([^\]]+)\]\((\/[^)\s]*)\)/';
    private const BOLD = '/\*\*(.+?)\*\*/';

    public static function html(string $text): HtmlString
    {
        $html = e($text);

        $html = preg_replace_callback(self::LINK, function (array $m) {
            // $m[1] / $m[2] are already escaped by e() above.
            return '<a href="' . url(html_entity_decode($m[2], ENT_QUOTES)) . '" class="text-dark-1 fw-500" style="text-decoration: underline;">' . $m[1] . '</a>';
        }, $html);

        $html = preg_replace(self::BOLD, '<strong>$1</strong>', $html);

        return new HtmlString($html);
    }

    /** Plain text (for JSON-LD): links keep their anchor text, bold markers are dropped. */
    public static function plain(string $text): string
    {
        $text = preg_replace(self::LINK, '$1', $text);

        return preg_replace(self::BOLD, '$1', $text);
    }

    /** Every internal path linked from a string (used by tests to catch dead links). */
    public static function paths(string $text): array
    {
        preg_match_all(self::LINK, $text, $m);

        return $m[2];
    }
}
