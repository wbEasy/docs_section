<?php
/**
 * docs_section/prose_helper.php
 * Prepares stored section HTML for output as prose.
 *
 * @package      docs_section
 * @author       Christian M. Stefan  (https://www.wbEasy.de)
 * @copyright    2026 Christian M. Stefan
 * @license      GNU GPL2 (see LICENSE)
 * @link         https://github.com/wbEasy/docs_section
 * @requirements WBCE 1.7.0, PHP 8.1, tiptap_editor 1.1.0
 */
if (count(get_included_files()) === 1) { header('HTTP/1.0 404 Not Found'); exit('404'); }

/**
 * Get stored section HTML ready to be shown as prose: queue the stylesheet and
 * scripts of the tiptap_editor module (which honours a template's own
 * prose.css / prose_overrides.css) and close toggles that an older editor saved
 * open. The caller puts the result into an element with class "wbce-prose".
 */
function docs_section_prose(string $html): string
{
    $include = WB_PATH . '/modules/tiptap_editor/include.php';
    if (is_readable($include)) {
        require_once $include;
    }
    if (function_exists('tiptap_frontend_assets')) {
        tiptap_frontend_assets(strpos($html, 'file-tree') !== false || strpos($html, 'page-tree') !== false);
    }

    if (stripos($html, 'ev-toggle') !== false) {
        $html = preg_replace_callback('/<details\b[^>]*\bev-toggle\b[^>]*>/i', static function (array $m): string {
            return preg_replace('/\s+open(?:\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+))?(?=[\s>\/])/i', '', $m[0]);
        }, $html) ?? $html;
    }
    return $html;
}
