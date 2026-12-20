<?php
/**
 * docs_section/add.php
 * Creates the section's record when a docs_section section is added.
 *
 * @package      docs_section
 * @author       Christian M. Stefan  (https://www.wbEasy.de)
 * @copyright    2026 Christian M. Stefan
 * @license      GNU GPL2 (see LICENSE)
 * @link         https://github.com/wbEasy/docs_section
 * @requirements WBCE 1.7.0, PHP 8.1, tiptap_editor 1.1.0
 */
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
