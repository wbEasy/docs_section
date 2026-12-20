<?php
/**
 * docs_section/index.php
 * Directory guard: sends visitors away from the module folder.
 *
 * @package      docs_section
 * @author       Christian M. Stefan  (https://www.wbEasy.de)
 * @copyright    2026 Christian M. Stefan
 * @license      GNU GPL2 (see LICENSE)
 */
// no directory access
header("Location: ../index.php", true, 301);
