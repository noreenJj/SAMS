(function ($) {
    'use strict';

    if (!$ || !$.fn || !$.fn.select2) {
        return;
    }

    var SKIP_SELECTOR = [
        '.no-select2',
        '.swal2-select',
        '.multiselect',
        '.multiselect-filtering',
        '[data-no-select2]'
    ].join(',');

    function shouldSkip(select) {
        var $select = $(select);

        if (!$select.is('select')) {
            return true;
        }

        if ($select.hasClass('select2-hidden-accessible')) {
            return true;
        }

        if ($select.is(SKIP_SELECTOR) || $select.closest('.dataTables_wrapper, .dataTables_length, .swal2-container, template').length) {
            return true;
        }

        if (select.id === 'search-select' || select.id === 'searchSectors' || select.id === 'searchCountry' || select.id === 'searchOffFairSpace') {
            return true;
        }

        return false;
    }

    function placeholderFor($select) {
        var emptyOption = $select.find('option[value=""]').first();
        if (emptyOption.length) {
            return $.trim(emptyOption.text()) || $select.data('placeholder') || null;
        }

        return $select.data('placeholder') || null;
    }

    function initSelect(select) {
        if (shouldSkip(select)) {
            return;
        }

        var $select = $(select);
        var currentValue = $select.val();
        var isMultiple = $select.prop('multiple');
        var $modal = $select.closest('.modal');
        var options = {
            width: '100%',
            minimumResultsForSearch: 0,
            dropdownParent: $modal.length ? $modal : $(document.body)
        };
        var placeholder = placeholderFor($select);

        if (placeholder) {
            options.placeholder = placeholder;
            options.allowClear = !$select.prop('required') && !isMultiple;
        }

        $select.select2(options);

        if (currentValue !== null && typeof currentValue !== 'undefined') {
            $select.val(currentValue).trigger('change.select2');
        }
    }

    function initAll(root) {
        $(root || document).find('select').each(function () {
            initSelect(this);
        });
    }

    $(window).on('load', function () {
        initAll(document);
    });

    $(document).on('shown.bs.modal', function (event) {
        $(event.target).find('select.select2-hidden-accessible').each(function () {
            var currentValue = $(this).val();
            $(this).select2('destroy');
            $(this).val(currentValue);
            initSelect(this);
        });
        initAll(event.target);
    });

    $(document).on('select2:open', function () {
        window.setTimeout(function () {
            var searchField = document.querySelector('.select2-container--open .select2-search__field');
            if (searchField) {
                searchField.focus();
            }
        }, 0);
    });

    window.samsInitSelects = initAll;
})(window.jQuery);
