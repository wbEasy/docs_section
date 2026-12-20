<?php
/**
 * docs_section/delete.php
 * Removes a section's record and its version history.
 *
 * @package      docs_section
 * @author       Christian M. Stefan  (https://www.wbEasy.de)
 * @copyright    2026 Christian M. Stefan
 * @license      GNU GPL2 (see LICENSE)
 * @link         https://github.com/wbEasy/docs_section
 * @requirements WBCE 1.7.0, PHP 8.1, tiptap_editor 1.1.0
 */
defined('WB_URL') or die();

$database->query(
    'DELETE FROM `{TP}mod_docs_section_versions` WHERE `section_id` = ?',
    [(int) $section_id]
);
$database->deleteRow('{TP}mod_docs_section', 'section_id', (int) $section_id);
