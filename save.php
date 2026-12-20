<?php
/**
 * docs_section/save.php — handles content save and settings save.
 * Dispatched by ?action=content or ?action=settings from modify.php forms.
 *
 * @package      docs_section
 * @author       Christian M. Stefan  (https://www.wbEasy.de)
 * @copyright    2026 Christian M. Stefan
 * @license      GNU GPL2 (see LICENSE)
 * @link         https://github.com/wbEasy/docs_section
 * @requirements WBCE 1.7.0, PHP 8.1, tiptap_editor 1.1.0
 */

require '../../config.php';

$admin_header = false;
require WB_PATH . '/modules/admin.php';

if (!$admin->checkFTAN()) {
    $admin->print_header();
    $admin->print_error(
        $MESSAGE['GENERIC_SECURITY_ACCESS'],
        ADMIN_URL . '/pages/modify.php?page_id=' . $page_id
    );
}

$action     = $_GET['action'] ?? 'content';
$sMediaUrl  = WB_URL . MEDIA_DIRECTORY;
$bBackLink  = isset($_POST['pagetree']);

/* ── Load current record for permission checks ───────────────────────────── */
$row = $database->fetchRow(
    'SELECT * FROM `{TP}mod_docs_section` WHERE `section_id` = ?',
    [(int) $section_id]
);

if (!$row) {
    $admin->print_header();
    $admin->print_error('Record not found.', ADMIN_URL . '/pages/modify.php?page_id=' . $page_id);
}

$current_uid  = (int) $admin->get_user_id();
$is_owner     = ($current_uid === 1 || $current_uid === (int) $row['owner_id']);
$can_edit     = !(bool) $row['lock_edit'] && ($is_owner || !(bool) $row['owner_only']);
$can_settings = $is_owner;

$redirect = ADMIN_URL . '/pages/modify.php?page_id=' . $page_id;

/* ── Settings save ───────────────────────────────────────────────────────── */
if ($action === 'settings') {
    if (!$can_settings) {
        $admin->print_header();
        $admin->print_error($MESSAGE['GENERIC_SECURITY_ACCESS'], $redirect);
    }

    $database->upsertRow('{TP}mod_docs_section', 'section_id', [
        'section_id'    => (int) $section_id,
        'page_id'       => (int) $page_id,
        'lock_edit'     => isset($_POST['lock_edit'])     ? 1 : 0,
        'owner_only'    => isset($_POST['owner_only'])    ? 1 : 0,
        'hide_frontend' => isset($_POST['hide_frontend']) ? 1 : 0,
    ]);

    if ($database->hasError()) {
        $admin->print_header();
        $admin->print_error($database->getError(), $redirect);
    }

    // "Hide on the website" decides what WBCE Search may index (search_index.php):
    // touch the section so the index follows at once.
    $admin->touchSection((int) $section_id);

    $alerts = new Alerts();
    $alerts->sessionToast($MESSAGE['PAGES_SAVED'], 'success');
    header('Location: ' . $redirect);
    exit;
}

/* ── Content save ────────────────────────────────────────────────────────── */
if (!$can_edit) {
    $admin->print_header();
    $admin->print_error($MESSAGE['GENERIC_SECURITY_ACCESS'], $redirect);
}

$content = $_POST[$field_name = 'content' . $section_id] ?? '';

$content = preg_replace(
    '@(<[^>]*=\s*")(' . preg_quote($sMediaUrl, '@') . ')([^">]*".*>)@siU',
    '$1{SYSVAR:MEDIA_REL}$3',
    $content
);

/* ── Save version of the new content (rotating max 10) ──────────────────── */
require_once __DIR__ . '/version_helper.php';
docs_section_save_version((int) $section_id, $content, $current_uid);

/* ── Update main record ──────────────────────────────────────────────────── */
$database->upsertRow('{TP}mod_docs_section', 'section_id', [
    'section_id' => (int) $section_id,
    'page_id'    => (int) $page_id,
    'content'    => $content,
    'text'       => strip_tags($content),
]);

if ($database->hasError()) {
    $admin->print_header();
    $admin->print_error($database->getError(), $redirect);
}

$admin->touchSection((int) $section_id);

$sec_anchor = defined('SEC_ANCHOR') && SEC_ANCHOR !== '' ? '#' . SEC_ANCHOR . $section_id : '';

if (defined('EDIT_ONE_SECTION') && EDIT_ONE_SECTION) {
    $redirect = ADMIN_URL . '/pages/modify.php?page_id=' . $page_id . '&docs_section=' . $section_id;
} elseif ($bBackLink) {
    $redirect = ADMIN_URL . '/pages/index.php';
} else {
    $redirect = ADMIN_URL . '/pages/modify.php?page_id=' . $page_id . $sec_anchor;
}

$alerts = new Alerts();
$alerts->sessionToast($MESSAGE['PAGES_SAVED'], 'success');
header('Location: ' . $redirect);
exit;
