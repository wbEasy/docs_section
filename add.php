<?php
defined('WB_URL') or die();

$database->insertRow('{TP}mod_docs_section', [
    'section_id'    => (int) $section_id,
    'page_id'       => (int) $page_id,
    'content'       => '',
    'text'          => '',
    'owner_id'      => (int) $admin->get_user_id(),
    'lock_edit'     => 0,
    'owner_only'    => 0,
    'hide_frontend' => 0,
]);
