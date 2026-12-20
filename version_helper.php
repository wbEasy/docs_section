<?php
/**
 * docs_section/version_helper.php
 * Version history helper (keeps the 10 latest versions of a section).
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
 * Insert a new version entry and prune the history to 10 entries.
 * Called from save.php, ajax_save.php, and restore.php.
 */
function docs_section_save_version(int $section_id, string $content, int $saved_by): void
{
    global $database;

    $database->insertRow('{TP}mod_docs_section_versions', [
        'section_id' => $section_id,
        'content'    => $content,
        'saved_by'   => $saved_by,
        'saved_at'   => time(),
    ]);

    // Keep only the 10 most recent versions
    $ids = $database->fetchAll(
        'SELECT `id` FROM `{TP}mod_docs_section_versions`
         WHERE `section_id` = ?
         ORDER BY `id` DESC',
        [$section_id]
    );

    if (count($ids) > 10) {
        foreach (array_slice($ids, 10) as $old) {
            $database->deleteRow('{TP}mod_docs_section_versions', 'id', (int) $old['id']);
        }
    }
}
