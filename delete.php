<?php
defined('WB_URL') or die();

$database->query(
    'DELETE FROM `{TP}mod_docs_section_versions` WHERE `section_id` = ?',
    [(int) $section_id]
);
$database->deleteRow('{TP}mod_docs_section', 'section_id', (int) $section_id);
