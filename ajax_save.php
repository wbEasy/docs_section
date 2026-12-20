<?php
/**
 * docs_section/ajax_save.php — AJAX save endpoint.
 * Accepts the same POST as save.php?action=content but responds with JSON.
 *
 * @package      docs_section
 * @author       Christian M. Stefan  (https://www.wbEasy.de)
 * @copyright    2026 Christian M. Stefan
 * @license      GNU GPL2 (see LICENSE)
 * @link         https://github.com/wbEasy/docs_section
 * @requirements WBCE 1.7.0, PHP 8.1, tiptap_editor 1.1.0
 */

require '../../config.php';

$admin = new Admin('pages', 'pages_modify', false);

header('Content-Type: application/json; charset=utf-8');

// IDKEY validation (non-consuming so repeated saves work)
$key = $admin->checkIDKEY('idKey', false, 'POST', true);
if ($key === false) {
    http_response_code(403);
    exit(json_encode(['ok' => false, 'error' => 'Invalid or expired key']));
}

$section_id = (int) ($_POST['section_id'] ?? 0);
$page_id    = (int) ($_POST['page_id']    ?? 0);

if (!$section_id || !$page_id) {
    http_response_code(400);
    exit(json_encode(['ok' => false, 'error' => 'Missing section_id or page_id']));
}

/* ── Permission check ────────────────────────────────────────────────────── */
$row = $database->fetchRow(
    'SELECT `lock_edit`, `owner_only`, `owner_id` FROM `{TP}mod_docs_section` WHERE `section_id` = ?',
    [$section_id]
);

if (!$row) {
    http_response_code(404);
    exit(json_encode(['ok' => false, 'error' => 'Record not found']));
}

$current_uid = (int) $admin->get_user_id();
$is_owner    = ($current_uid === 1 || $current_uid === (int) $row['owner_id']);
$can_edit    = !(bool) $row['lock_edit'] && ($is_owner || !(bool) $row['owner_only']);

if (!$can_edit) {
    http_response_code(403);
    exit(json_encode(['ok' => false, 'error' => 'Access denied']));
}

/* ── Content processing ──────────────────────────────────────────────────── */
$sMediaUrl = WB_URL . MEDIA_DIRECTORY;
$content   = $_POST['content' . $section_id] ?? '';

$content = preg_replace(
    '@(<[^>]*=\s*")(' . preg_quote($sMediaUrl, '@') . ')([^">]*".*>)@siU',
    '$1{SYSVAR:MEDIA_REL}$3',
    $content
);

/* ── Version + main update ───────────────────────────────────────────────── */
require_once __DIR__ . '/version_helper.php';
docs_section_save_version($section_id, $content, $current_uid);

$database->upsertRow('{TP}mod_docs_section', 'section_id', [
    'section_id' => $section_id,
    'page_id'    => $page_id,
    'content'    => $content,
    'text'       => strip_tags($content),
]);

if ($database->hasError()) {
    http_response_code(500);
    (new Alerts(false))->toast($database->getError(), 'error');
    exit(json_encode(['ok' => false, 'error' => $database->getError()]));
}

$admin->touchSection($section_id);

(new Alerts(false))->toast('MESSAGE:CHANGES_SAVE_SUCCESS', 'success');

exit(json_encode(['ok' => true]));
