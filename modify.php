<?php
/**
 * docs_section/modify.php
 * Backend view of a section: editor, settings and version history.
 *
 * @package      docs_section
 * @author       Christian M. Stefan  (https://www.wbEasy.de)
 * @copyright    2026 Christian M. Stefan
 * @license      GNU GPL2 (see LICENSE)
 * @link         https://github.com/wbEasy/docs_section
 * @requirements WBCE 1.7.0, PHP 8.1, tiptap_editor 1.1.0
 */
defined('WB_URL') or die();

/* ── Load section record ─────────────────────────────────────────────────── */
$row = $database->fetchRow(
    'SELECT * FROM `{TP}mod_docs_section` WHERE `section_id` = ?',
    [(int) $section_id]
);
if (!$row) {
    echo '<p class="error">docs_section: record not found for section_id ' . (int) $section_id . '</p>';
    return;
}

/* ── Permissions ─────────────────────────────────────────────────────────── */
$current_uid  = (int) $admin->get_user_id();
$is_owner     = ($current_uid === 1 || $current_uid === (int) $row['owner_id']);
$can_edit     = !(bool) $row['lock_edit'] && ($is_owner || !(bool) $row['owner_only']);
$can_settings = $is_owner;

/* ── Prepare content for editor ──────────────────────────────────────────── */
$sMediaUrl      = WB_URL . MEDIA_DIRECTORY;
$content        = htmlspecialchars(
    str_replace('{SYSVAR:MEDIA_REL}', $sMediaUrl, $row['content'])
);
$previewContent = str_replace('{SYSVAR:MEDIA_REL}', $sMediaUrl, $row['content']);

/* ── Load editor assets ──────────────────────────────────────────────────── */
if ($can_edit) {
    // Editor loading + selection (prefer TipTap, else the default editor) and the
    // textarea fallback are handled by the WysiwygEditor dispatcher at render time
    // (see the editor chain in the form below).
    Alerts::ensureToastAssets();
    I::insertJsFile(WB_URL . '/modules/docs_section/ajax_save.js', 'BODY BTM-');
} elseif ($previewContent !== '') {
    require_once __DIR__ . '/prose_helper.php';
    $previewContent = docs_section_prose($previewContent);
}

/* ── Version history (owner/admin only) ──────────────────────────────────── */
$versions = [];
if ($can_settings) {
    $versions = $database->fetchAll(
        'SELECT v.id, v.saved_by, v.saved_at,
                COALESCE(NULLIF(u.display_name,""), u.username, "–") AS who
         FROM `{TP}mod_docs_section_versions` v
         LEFT JOIN `{TP}users` u ON u.user_id = v.saved_by
         WHERE v.section_id = ?
         ORDER BY v.id DESC
         LIMIT 10',
        [(int) $section_id]
    );
}

$sid      = (int) $section_id;
$field_id = 'content' . $sid;

/* ── Inline styles (scoped to ds- prefix) ───────────────────────────────── */
?>
<style>
.ds-toolbar{display:flex;align-items:center;justify-content:space-between;gap:8px;padding:6px 0 8px;flex-wrap:wrap}
.ds-toolbar-left{display:flex;align-items:center;gap:6px;flex-wrap:wrap}
.ds-toolbar-right{display:flex;align-items:center;gap:4px}
.ds-icon-btn{display:inline-flex;align-items:center;justify-content:center;width:32px;height:32px;
  padding:0;border:1px solid #ccc;background:#f5f5f5;border-radius:5px;cursor:pointer;
  color:#666;font-size:15px;transition:background .12s,color .12s,border-color .12s;line-height:1}
.ds-icon-btn:hover{background:#e5e5e5;color:#333;border-color:#bbb}
.ds-icon-btn.ds-active{background:#3a7bc8;border-color:#2f69b0;color:#fff}
.ds-icon-btn .fa{pointer-events:none}
.ds-notice{display:flex;align-items:center;gap:8px;padding:10px 14px;margin-bottom:8px;
  border-radius:6px;font-size:13px;background:#fff8e1;border:1px solid #f5cc5a;color:#7a5f00}
.ds-panel{border:1px solid #ddd;border-radius:6px;margin-top:4px;overflow:hidden;
  background:#fafafa;animation:ds-in .14s ease}
@keyframes ds-in{from{opacity:0;transform:translateY(-5px)}to{opacity:1;transform:none}}
.ds-panel-inner{padding:14px 16px}
.ds-settings-row{display:flex;gap:10px;align-items:flex-start;padding:7px 0;
  border-bottom:1px solid #eee}
.ds-settings-row:last-child{border-bottom:none}
.ds-settings-row input[type=checkbox]{margin-top:3px;flex-shrink:0}
.ds-settings-label strong{display:block;font-size:13px;margin-bottom:1px}
.ds-settings-label span{font-size:11px;color:#999;line-height:1.3}
.ds-versions-table{width:100%;border-collapse:collapse;font-size:13px}
.ds-versions-table th{text-align:left;padding:5px 10px;border-bottom:2px solid #e0e0e0;
  color:#666;font-weight:600;font-size:12px;text-transform:uppercase;letter-spacing:.03em}
.ds-versions-table td{padding:6px 10px;border-bottom:1px solid #f0f0f0;vertical-align:middle}
.ds-versions-table tr:last-child td{border-bottom:none}
.ds-versions-table tr.ds-current td{background:#f0f6ff}
.ds-restore-btn{font-size:12px;padding:3px 9px;border:1px solid #ccc;background:#fff;
  border-radius:4px;cursor:pointer;color:#444;transition:background .12s}
.ds-restore-btn:hover{background:#e8f0fe;border-color:#3a7bc8;color:#3a7bc8}
.ds-badge{display:inline-block;font-size:10px;padding:1px 5px;border-radius:3px;
  font-weight:600;vertical-align:middle;margin-left:4px}
.ds-badge-current{background:#dbeafe;color:#1e40af}
.ds-preview{padding:16px 18px;border:1px solid #e0e0e0;border-radius:8px;background:#fff;margin-top:4px;font-size:15px}
.ds-status-badge{cursor:default!important;pointer-events:none;opacity:.9}
.ds-status-badge:hover{background:inherit!important;border-color:inherit!important;color:inherit!important}
.ds-status-owner{border-color:#f5cc5a!important;color:#a16207!important;background:#fff8e1!important}
.ds-status-hidden{border-color:#d0d0d0!important;color:#777!important;background:#f5f5f5!important}
</style>

<?php /* ── Content form ────────────────────────────────────────────────────── */ ?>
<?php if ($can_edit): ?>
<form name="docs_section<?= $sid ?>"
      id="docs_form_<?= $sid ?>"
      action="<?= WB_URL ?>/modules/docs_section/save.php?action=content"
      method="post"
      data-ajax-url="<?= WB_URL ?>/modules/docs_section/ajax_save.php">
    <input type="hidden" name="page_id"    value="<?= $page_id ?>">
    <input type="hidden" name="section_id" value="<?= $sid ?>">
    <?= $admin->getFTAN() ?>
    <input type="hidden" name="idKey" value="<?= $admin->getIDKEY($sid) ?>">

    <?php
    // Editor chain: prefer TipTap, fall back to the site's default editor. Until
    // TipTap exposes tiptap_editor_wysiwyg_render(), the dispatcher falls through
    // to the default editor automatically.
    // No 'height' override here on purpose — same reasoning as wysiwyg/modify.php:
    // an explicit value always wins over the preset's own configured height,
    // silently ignoring the configurator's "Standardhöhe" setting.
    WysiwygEditor::init($field_id, $content, [
        'editor' => 'tiptap_editor>tinymce_wbce',
    ]);
    ?>

    <div class="ds-toolbar">
        <div class="ds-toolbar-left">
            <input name="modify"   type="submit" value="<?= $TEXT['SAVE'] ?>"
                   style="min-width:90px">
            <input name="pagetree" type="submit"
                   id="docs_saveback_<?= $sid ?>"
                   value="<?= $TEXT['SAVE'] . ' &amp; ' . $TEXT['BACK'] ?>"
                   style="min-width:90px">
            <label style="cursor:pointer;user-select:none;font-size:13px;display:flex;align-items:center;gap:4px"
                   title="Save without page reload (Ctrl+S)">
                <input type="checkbox" id="docs_ajaxsave_<?= $sid ?>">AjaxSave
            </label>
        </div>
        <div class="ds-toolbar-right">
            <?php if ($row['hide_frontend']): ?>
            <span class="ds-icon-btn ds-status-badge ds-status-hidden" title="Im Frontend ausgeblendet">
                <i class="fa fa-eye-slash"></i>
            </span>
            <?php endif ?>
            <?php if ($row['owner_only']): ?>
            <span class="ds-icon-btn ds-status-badge ds-status-owner" title="Nur ich kann editieren">
                <i class="fa fa-user-secret"></i>
            </span>
            <?php endif ?>
            <?php if ($can_settings): ?>
            <button type="button" class="ds-icon-btn" id="ds-btn-settings-<?= $sid ?>"
                    title="Einstellungen"
                    onclick="dsTogglePanel(<?= $sid ?>,'settings')">
                <i class="fa fa-cog"></i>
            </button>
            <?php if (!empty($versions)): ?>
            <button type="button" class="ds-icon-btn" id="ds-btn-history-<?= $sid ?>"
                    title="Versionsverlauf (<?= count($versions) ?>)"
                    onclick="dsTogglePanel(<?= $sid ?>,'history')">
                <i class="fa fa-history"></i>
            </button>
            <?php endif ?>
            <?php endif ?>
            <input name="cancel" type="button" value="<?= $TEXT['CANCEL'] ?>"
                   onclick="window.location='index.php'"
                   style="min-width:80px;margin-left:4px">
        </div>
    </div>
</form>

<?php elseif ($can_settings): ?>
<div class="ds-notice">
    <i class="fa fa-lock" style="font-size:16px"></i>
    <?= (bool)$row['lock_edit'] ? 'Bearbeitung gesperrt.' : 'Nur du kannst diese Section bearbeiten.' ?>
    <?php if ($row['hide_frontend']): ?>
    <span class="ds-icon-btn ds-status-badge ds-status-hidden" title="Im Frontend ausgeblendet" style="margin-left:2px">
        <i class="fa fa-eye-slash"></i>
    </span>
    <?php endif ?>
    <button type="button" class="ds-icon-btn" id="ds-btn-settings-<?= $sid ?>"
            title="Einstellungen" style="margin-left:auto"
            onclick="dsTogglePanel(<?= $sid ?>,'settings')">
        <i class="fa fa-cog"></i>
    </button>
    <?php if (!empty($versions)): ?>
    <button type="button" class="ds-icon-btn" id="ds-btn-history-<?= $sid ?>"
            title="Versionsverlauf" onclick="dsTogglePanel(<?= $sid ?>,'history')">
        <i class="fa fa-history"></i>
    </button>
    <?php endif ?>
</div>
<?php if ($previewContent !== ''): ?>
<div class="ds-preview wbce-prose"><?= $previewContent ?></div>
<?php endif ?>

<?php else: ?>
<div class="ds-notice">
    <i class="fa fa-lock" style="font-size:16px"></i>
    <?= (bool)$row['lock_edit'] ? 'Bearbeitung gesperrt.' : 'Kein Bearbeitungszugriff.' ?>
</div>
<?php if ($previewContent !== ''): ?>
<div class="ds-preview wbce-prose"><?= $previewContent ?></div>
<?php endif ?>
<?php endif ?>

<?php /* ── Settings panel ──────────────────────────────────────────────────── */ ?>
<?php if ($can_settings): ?>
<div class="ds-panel" id="ds-panel-settings-<?= $sid ?>" style="display:none">
    <form action="<?= WB_URL ?>/modules/docs_section/save.php?action=settings"
          method="post">
        <div class="ds-panel-inner">
            <input type="hidden" name="page_id"    value="<?= $page_id ?>">
            <input type="hidden" name="section_id" value="<?= $sid ?>">
            <?= $admin->getFTAN() ?>

            <div class="ds-settings-row">
                <input type="checkbox" id="ds_lock_<?= $sid ?>" name="lock_edit" value="1"
                       <?= $row['lock_edit'] ? 'checked' : '' ?>>
                <div class="ds-settings-label">
                    <label for="ds_lock_<?= $sid ?>">
                        <strong>Bearbeitung sperren</strong>
                        <span>Niemand kann den Inhalt bearbeiten &mdash; du kannst ihn hier wieder entsperren</span>
                    </label>
                </div>
            </div>
            <div class="ds-settings-row">
                <input type="checkbox" id="ds_owner_<?= $sid ?>" name="owner_only" value="1"
                       <?= $row['owner_only'] ? 'checked' : '' ?>>
                <div class="ds-settings-label">
                    <label for="ds_owner_<?= $sid ?>">
                        <strong>Nur ich kann editieren</strong>
                        <span>Andere Redakteure sehen nur eine Sperrnotiz (Super-Admin ausgenommen)</span>
                    </label>
                </div>
            </div>
            <div class="ds-settings-row">
                <input type="checkbox" id="ds_hide_<?= $sid ?>" name="hide_frontend" value="1"
                       <?= $row['hide_frontend'] ? 'checked' : '' ?>>
                <div class="ds-settings-label">
                    <label for="ds_hide_<?= $sid ?>">
                        <strong>Im Frontend ausblenden</strong>
                        <span>Die Section wird im Besucher-Frontend nicht ausgegeben</span>
                    </label>
                </div>
            </div>

            <div style="margin-top:12px">
                <input type="submit" value="Einstellungen speichern">
            </div>
        </div>
    </form>
</div>

<?php /* ── Version history panel ────────────────────────────────────────────── */ ?>
<?php if (!empty($versions)): ?>
<div class="ds-panel" id="ds-panel-history-<?= $sid ?>" style="display:none">
    <div class="ds-panel-inner">
        <table class="ds-versions-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Gespeichert</th>
                    <th>Von</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($versions as $i => $v): ?>
                <tr<?= $i === 0 ? ' class="ds-current"' : '' ?>>
                    <td style="color:#bbb;width:30px"><?= count($versions) - $i ?></td>
                    <td><?= date('d.m.Y H:i', (int) $v['saved_at']) ?></td>
                    <td><?= htmlspecialchars($v['who']) ?></td>
                    <td style="text-align:right">
                        <?php if ($i === 0): ?>
                            <span class="ds-badge ds-badge-current">aktuell</span>
                        <?php else: ?>
                            <form method="post"
                                  action="<?= WB_URL ?>/modules/docs_section/restore.php"
                                  style="display:inline"
                                  onsubmit="return confirm('Version <?= count($versions) - $i ?> wiederherstellen?')">
                                <input type="hidden" name="page_id"    value="<?= $page_id ?>">
                                <input type="hidden" name="section_id" value="<?= $sid ?>">
                                <input type="hidden" name="version_id" value="<?= (int) $v['id'] ?>">
                                <?= $admin->getFTAN() ?>
                                <button type="submit" class="ds-restore-btn">
                                    <i class="fa fa-undo"></i> Wiederherstellen
                                </button>
                            </form>
                        <?php endif ?>
                    </td>
                </tr>
            <?php endforeach ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif ?>

<script>
function dsTogglePanel(sid, name) {
    var panel = document.getElementById('ds-panel-' + name + '-' + sid);
    var btn   = document.getElementById('ds-btn-' + name + '-' + sid);
    if (!panel) return;
    var isOpen = panel.style.display !== 'none';
    panel.style.display = isOpen ? 'none' : '';
    if (btn) btn.classList.toggle('ds-active', !isOpen);
}

// In locked mode the panels live after the long preview in the DOM.
// Move them directly after the notice so they appear where the user expects them.
(function () {
    var notice = document.querySelector('.ds-notice');
    if (!notice) return;
    var parent = notice.parentNode;
    var insertRef = notice.nextSibling;
    parent.querySelectorAll('.ds-panel').forEach(function (p) {
        parent.insertBefore(p, insertRef);
        insertRef = p.nextSibling;
    });
}());
</script>
<?php endif ?>
