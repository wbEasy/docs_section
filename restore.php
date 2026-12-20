<?php
/**
 * docs_section/restore.php — restores a historical version.
 * Saves current content as a new version first so nothing is lost.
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

$version_id = (int) ($_POST['version_id'] ?? 0);
$redirect   = ADMIN_URL . '/pages/modify.php?page_id=' . $page_id;

if (!$version_id || !$section_id || !$page_id) {
    $admin->print_header();
    $admin->print_error('Missing parameters.', $redirect);
}

/* ── Permission check ────────────────────────────────────────────────────── */
$row = $database->fetchRow(
    'SELECT * FROM `{TP}mod_docs_section` WHERE `section_id` = ?',
    [(int) $section_id]
);

if (!$row) {
    $admin->print_header();
    $admin->print_error('Record not found.', $redirect);
}

$current_uid  = (int) $admin->get_user_id();
$is_owner     = ($current_uid === 1 || $current_uid === (int) $row['owner_id']);
$can_settings = $is_owner;

if (!$can_settings) {
    $admin->print_header();
    $admin->print_error($MESSAGE['GENERIC_SECURITY_ACCESS'], $redirect);
}

/* ── Load the requested version ──────────────────────────────────────────── */
$version = $database->fetchRow(
    'SELECT `content` FROM `{TP}mod_docs_section_versions`
     WHERE `id` = ? AND `section_id` = ?',
    [$version_id, (int) $section_id]
);

if (!$version) {
    $admin->print_header();
    $admin->print_error('Version not found.', $redirect);
}

/* ── Save current content as new version before overwriting ─────────────── */
require_once __DIR__ . '/version_helper.php';
if ($row['content'] !== '') {
    docs_section_save_version((int) $section_id, $row['content'], $current_uid);
}

/* ── Write restored content to main record ───────────────────────────────── */
$database->upsertRow('{TP}mod_docs_section', 'section_id', [
    'section_id' => (int) $section_id,
    'page_id'    => (int) $page_id,
    'content'    => $version['content'],
    'text'       => strip_tags($version['content']),
]);

if ($database->hasError()) {
    $admin->print_header();
    $admin->print_error($database->getError(), $redirect);
}

$admin->touchSection((int) $section_id);

$alerts = new Alerts();
$alerts->sessionToast('Version wiederhergestellt.', 'success');
header('Location: ' . $redirect);
exit;
