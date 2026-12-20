<?php
/**
 * docs_section — search_index.php
 *
 * Tells WBCE Search (core module wbce_search, WBCE 1.7+) what to index for a
 * docs_section: the text of the section, as one row for the page. Only WBCE
 * Search reads this file; docs_section never loads it. See
 * modules/wbce_search/SEARCH_INDEX_HOWTO.md.
 *
 * Why a callback and not a table definition: a section the author set to
 * "hide on the website" (hide_frontend) shows nothing to a visitor, and WBCE
 * Search checks only the rights of the PAGE — whatever is indexed here can be
 * found by everybody who may see the page. So the text of such a section
 * must not be indexed. The page itself stays findable by its title (a row
 * without text).
 *
 * Kept up to date by the module: save.php, ajax_save.php and restore.php
 * touch the section and its page (modified_when), which makes WBCE Search
 * re-index the section — also for the settings form, so hiding a section
 * removes its text from the index at once. The Agent Bridge does the same
 * (docs_set, docs_restore). Text written by other means needs "Update changed"
 * or a "Full rebuild" in the WBCE Search admin tool.
 *
 * @package      docs_section
 * @author       Christian M. Stefan  (https://www.wbEasy.de)
 * @copyright    2026 Christian M. Stefan
 * @license      GNU GPL2 (see LICENSE)
 * @link         https://github.com/wbEasy/docs_section
 * @requirements WBCE 1.7.0, PHP 8.1, tiptap_editor 1.1.0
 */

defined('WB_PATH') or die();

return [
    'callback' => static function (
        Database $database, array $def, array $section,
        int $pid, int $sid, string $module,
        string $page_title, string $description, string $keywords,
        string $visibility, int $searching, int $now
    ): int {
        $row = $database->fetchRow(
            'SELECT `content`, `hide_frontend` FROM `{TP}mod_docs_section` WHERE `section_id` = ?',
            [$sid]
        );

        // Exactly what view.php shows: nothing when the section is hidden.
        $html = ($row && !(int) $row['hide_frontend']) ? (string) $row['content'] : '';

        // The stored text carries the media placeholder in every <img src>;
        // plainText() removes tags, so no URL reaches the index.
        $content = WbceSearchIndexer::plainText($html);

        // One row for the section (item_id 0 = "the section itself"). It is
        // written even when there is no text: returning 0 would make WBCE
        // Search store a marker row ("nothing to find") and the page could
        // not be found by its title either.
        $database->insertRow('{TP_SEARCH}index', [
            'page_id'     => $pid,
            'section_id'  => $sid,
            'item_id'     => 0,
            'module'      => $module,
            'title'       => $page_title,
            'item_title'  => '',
            'description' => $description,
            'keywords'    => $keywords,
            'content'     => $content,
            'detail_url'  => '',
            'thumb_url'   => '',
            'visibility'  => $visibility,
            'searching'   => $searching,
            'indexed_at'  => $now,
        ]);

        return $database->hasError() ? 0 : 1;
    },
];
