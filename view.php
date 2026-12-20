<?php
defined('WB_URL') or die();

$row = $database->fetchRow(
    'SELECT `content`, `hide_frontend` FROM `{TP}mod_docs_section` WHERE `section_id` = ?',
    [(int) $section_id]
);

if (!$row || $row['hide_frontend']) {
    return;
}

$output  = str_replace('{SYSVAR:MEDIA_REL}', WB_URL . MEDIA_DIRECTORY, $row['content']);
$ftBase  = WB_URL . '/modules/tiptap_editor/assets/';

I::insertCssFile($ftBase . 'prose.css');
I::insertJsFile($ftBase . 'prose.js', 'BODY BTM-');

if (strpos($output, 'file-tree') !== false || strpos($output, 'page-tree') !== false) {
    I::insertCssFile($ftBase . 'filetree.css');
    I::insertJsFile($ftBase . 'filetree.js', 'BODY BTM-');
}

echo '<div class="wbce-prose">' . $output . '</div>';
