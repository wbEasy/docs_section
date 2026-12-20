<?php
/**
 * docs_section — precheck.php
 *
 * Read by the WBCE addon installer before the module is installed or upgraded.
 * If one check fails, the installer refuses the module and says which one.
 *
 * The module shows its content with the stylesheet and scripts of tiptap_editor,
 * which also provides the editor (tiptap_frontend_assets() exists from 1.1.0 on).
 *
 * @package      docs_section
 * @author       Christian M. Stefan  (https://www.wbEasy.de)
 * @copyright    2026 Christian M. Stefan
 * @license      GNU GPL2 (see LICENSE)
 * @link         https://github.com/wbEasy/docs_section
 * @requirements WBCE 1.7.0, PHP 8.1, tiptap_editor 1.1.0
 */

if (!defined('WB_PATH')) {
    if (!headers_sent()) { header('Location: ../index.php', true, 301); }
    die('<head><title>Access denied</title></head><body><h2 style="color:red;margin:3em auto;text-align:center;">Cannot access this file directly</h2></body></html>');
}

$PRECHECK = [];

$PRECHECK['WBCE_VERSION'] = [
    'VERSION'  => '1.7.0',
    'OPERATOR' => '>=',
];

$PRECHECK['PHP_VERSION'] = [
    'VERSION'  => '8.1.0',
    'OPERATOR' => '>=',
];

$PRECHECK['WB_ADDONS'] = [
    'tiptap_editor' => [
        'VERSION'  => '1.1.0',
        'OPERATOR' => '>=',
    ],
];
