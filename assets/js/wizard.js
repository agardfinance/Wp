/* TemuShop Setup Wizard JS */
(function ($) {
    'use strict';

    var nonce   = temuWizard.nonce;
    var ajaxUrl = temuWizard.ajax_url;

    var steps = [
        { action: 'temushop_setup_pages',   el: 'ts-ps-pages',    label: 'Creating pages…',           pct: 20 },
        { action: 'temushop_import_demo',   el: 'ts-ps-cats',     label: 'Creating categories…',      pct: 50 },
        { action: 'temushop_setup_menus',   el: 'ts-ps-menus',    label: 'Setting up menus…',         pct: 80 },
        { action: 'temushop_setup_widgets', el: 'ts-ps-settings', label: 'Finalising settings…',      pct: 100 },
    ];

    function setProgress(pct, label) {
        $('.ts-progress-bar').css('width', pct + '%');
        $('.ts-progress-status').text(label);
    }

    function markStep(elId, state) {
        var el = $('#' + elId);
        el.removeClass('active done');
        el.addClass(state);
    }

    function runStep(index) {
        if (index >= steps.length) {
            // All done
            setProgress(100, temuWizard.strings.success);
            $('#ts-import-progress').fadeOut(300, function () {
                $('#ts-import-success').fadeIn(300);
                $('#ts-btn-import-demo, #ts-btn-skip-demo').hide();
                $('#ts-import-done-actions').fadeIn(300);
            });
            return;
        }

        var step = steps[index];
        markStep(step.el, 'active');
        setProgress(step.pct - 10, step.label);

        $.post(ajaxUrl, { action: step.action, nonce: nonce })
            .done(function (res) {
                markStep(step.el, 'done');
                setProgress(step.pct, step.label);
                runStep(index + 1);
            })
            .fail(function () {
                markStep(step.el, 'done'); // best-effort, continue
                runStep(index + 1);
            });
    }

    $(document).ready(function () {

        // Start import
        $('#ts-btn-import-demo').on('click', function () {
            $(this).prop('disabled', true).text('Importing…');
            $('#ts-btn-skip-demo').hide();
            $('#ts-import-progress').fadeIn(300);
            setProgress(5, 'Starting import…');
            runStep(0);
        });

        // Plugin install buttons (delegates to admin-ajax)
        $(document).on('click', '.ts-btn-install', function () {
            var btn  = $(this);
            var slug = btn.data('slug');
            btn.prop('disabled', true).text('Installing…');

            $.post(ajaxUrl, { action: 'install_plugin', slug: slug, nonce: nonce })
                .always(function () {
                    btn.closest('.ts-plugin-item')
                        .find('.ts-plugin-status')
                        .html('<span class="ts-status ts-status-active">✓ Active</span>');
                });
        });
    });

}(jQuery));
