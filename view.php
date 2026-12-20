<?php
/**
 * docs_section/view.php
 * Frontend output of a section.
 *
 * @package      docs_section
 * @author       Christian M. Stefan  (https://www.wbEasy.de)
 * @copyright    2026 Christian M. Stefan
 * @license      GNU GPL2 (see LICENSE)
 * @link         https://github.com/wbEasy/docs_section
 * @requirements WBCE 1.7.0, PHP 8.1, tiptap_editor 1.1.0
 */
defined('WB_URL') or die();

$row = $database->fetchRow(
    'SELECT `content`, `hide_frontend` FROM `{TP}mod_docs_section` WHERE `section_id` = ?',
    [(int) $section_id]
);

if (!$row || $row['hide_frontend']) {
    return;
}

require_once __DIR__ . '/prose_helper.php';

$output = docs_section_prose(str_replace('{SYSVAR:MEDIA_REL}', WB_URL . MEDIA_DIRECTORY, $row['content']));

echo '<div class="wbce-prose">' . $output . '</div>';
