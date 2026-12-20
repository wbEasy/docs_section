<?php
/**
 * docs_section/uninstall.php
 * Run when the module is removed: drops the tables.
 *
 * @package      docs_section
 * @author       Christian M. Stefan  (https://www.wbEasy.de)
 * @copyright    2026 Christian M. Stefan
 * @license      GNU GPL2 (see LICENSE)
 * @link         https://github.com/wbEasy/docs_section
 * @requirements WBCE 1.7.0, PHP 8.1, tiptap_editor 1.1.0
 */
defined('WB_URL') or die();

$database->query('DROP TABLE IF EXISTS `{TP}mod_docs_section_versions`');
$database->query('DROP TABLE IF EXISTS `{TP}mod_docs_section`');
