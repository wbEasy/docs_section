<?php
defined('WB_URL') or die();

$database->query('DROP TABLE IF EXISTS `{TP}mod_docs_section_versions`');
$database->query('DROP TABLE IF EXISTS `{TP}mod_docs_section`');
