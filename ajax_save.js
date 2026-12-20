/**
 * docs_section/ajax_save.js
 *
 * AjaxSave for docs_section. Loaded once per page via I::insertJsFile().
 * Wires all docs_section forms found on the page.
 *
 * Editor-agnostic: before serializing the form we run every callback registered
 * in window.WBCE_WYSIWYG_FLUSH (see framework/WysiwygEditor.php). TinyMCE registers
 * a triggerSave() there; TipTap live-syncs its hidden textarea and needs none. So
 * whichever editor the WysiwygEditor dispatcher picked, the field is current.
 *
 * Toast feedback via HX-Trigger header (same mechanism as wysiwyg module).
 *
 * @package      docs_section
 * @author       Christian M. Stefan  (https://www.wbEasy.de)
 * @copyright    2026 Christian M. Stefan
 * @license      GNU GPL2 (see LICENSE)
 * @link         https://github.com/wbEasy/docs_section
 * @requirements WBCE 1.7.0, PHP 8.1, tiptap_editor 1.1.0
 */
(function ($) {
    'use strict';

    function fireToast(xhr) {
        var raw = xhr && xhr.getResponseHeader('HX-Trigger');
        if (!raw) return;
        var ev;
        try { ev = JSON.parse(raw); } catch (e) { return; }
        var t = ev.showToast;
        if (!t || typeof window.showToast !== 'function') return;
        var toasts = Array.isArray(t.queue) ? t.queue : [t];
        toasts.forEach(function (item) {
            window.showToast(
                item.message  || '',
                item.type     || 'success',
                typeof item.duration !== 'undefined' ? item.duration : 4000,
                item.icon     || ''
            );
        });
    }

    function initSection($form) {
        var sid     = $form.find('input[name="section_id"]').val();
        var ajaxUrl = $form.data('ajax-url');
        var lsKey   = 'docs_section_ajaxSave_' + sid;

        var $cb       = $('#docs_ajaxsave_' + sid);
        var $saveBack = $('#docs_saveback_'  + sid);

        if (!$cb.length) return;

        var enabled = localStorage.getItem(lsKey) === 'true';
        $cb.prop('checked', enabled);
        $saveBack.toggle(!enabled);

        $cb.on('change', function () {
            enabled = this.checked;
            localStorage.setItem(lsKey, enabled ? 'true' : 'false');
            $saveBack.toggle(!enabled);
        });

        function doAjaxSave() {
            // Flush the active editor(s) into their form fields first (agnostic).
            (window.WBCE_WYSIWYG_FLUSH || []).forEach(function (fn) {
                try { fn(); } catch (e) {}
            });
            $.post(ajaxUrl, $form.serialize())
                .done(function (r, status, xhr) { fireToast(xhr); })
                .fail(function (xhr)            { fireToast(xhr); });
        }

        $form.on('submit', function (e) {
            if (!enabled) return;
            e.preventDefault();
            doAjaxSave();
        });

        $(document).on('keydown.docs_section_' + sid, function (e) {
            if ((e.ctrlKey || e.metaKey) && e.key === 's' && enabled) {
                e.preventDefault();
                doAjaxSave();
            }
        });
    }

    $('form[data-ajax-url][id^="docs_form_"]').each(function () {
        initSection($(this));
    });

})(jQuery);
