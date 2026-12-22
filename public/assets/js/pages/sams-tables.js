(function ($) {
    'use strict';

    var PAGE_SIZES = [10, 25, 50, 100];

    function textOf(node) {
        return (node && (node.textContent || '')).replace(/\s+/g, ' ').trim();
    }

    function isDataTable(table) {
        return !!(window.jQuery && $.fn.DataTable && $.fn.DataTable.isDataTable(table));
    }

    function headerCells(table) {
        if (!table.tHead || !table.tHead.rows.length) {
            return [];
        }
        return Array.prototype.slice.call(table.tHead.rows[table.tHead.rows.length - 1].cells);
    }

    function listingRoot(table) {
        return table.closest('.panel, .content') || table.parentElement;
    }

    function laravelPager(table) {
        var root = listingRoot(table);
        if (!root) {
            return null;
        }
        return root.querySelector('.sams-google-pagination, ul.pagination, nav .pagination');
    }

    function hasExistingSearch(table) {
        if (isDataTable(table)) {
            return true;
        }
        var root = listingRoot(table);
        if (!root) {
            return false;
        }
        return !!(
            root.querySelector('#discountRequestFilter input[type="search"], input[name="q"][type="search"], .dataTables_filter input, #search-select, input[placeholder*="Search"], input[placeholder*="search"]')
        );
    }

    function shouldSkipTable(table) {
        if (!table || table.classList.contains('sams-table-skip') || table.dataset.samsReady === '1') {
            return true;
        }
        if (table.closest('.modal, .navbar, .sidebar, .navigation, #printable, .printable')) {
            return true;
        }
        if (!table.tHead || !table.tBodies.length) {
            return true;
        }
        if (headerCells(table).length < 2) {
            return true;
        }
        if (table.tBodies[0].querySelector(':scope > tr > th')) {
            return true;
        }
        return false;
    }

    function actionColumnIndex(table) {
        var headers = headerCells(table);
        for (var i = 0; i < headers.length; i++) {
            var label = textOf(headers[i]).toUpperCase();
            if (label === 'ACTION' || label === 'ACTIONS' || label.indexOf('ACTION') !== -1) {
                return i;
            }
        }
        return -1;
    }

    function cellLooksLikeActions(cell) {
        if (!cell) {
            return false;
        }
        return !!(
            cell.querySelector('.icons-list .dropdown, .btn, button, form, a.btn, [data-toggle="modal"], [data-toggle="dropdown"]')
        );
    }

    function moreIcon() {
        return '<span class="sams-more-icon" aria-hidden="true">&#8942;</span>';
    }

    function restyleExistingMenu(cell) {
        var toggle = cell.querySelector('.dropdown-toggle');
        var menu = cell.querySelector('.dropdown-menu');
        if (toggle) {
            toggle.classList.add('sams-action-toggle');
            toggle.setAttribute('aria-label', 'Actions');
            toggle.setAttribute('title', 'Actions');
            toggle.innerHTML = moreIcon();
        }
        if (menu) {
            menu.classList.add('sams-action-dropdown', 'dropdown-menu-right');
        }
        cell.classList.add('sams-action-cell');
    }

    function convertActionCell(cell) {
        if (!cell || cell.dataset.samsActions === '1') {
            return;
        }
        if (cell.querySelector('.icons-list .dropdown, .sams-row-actions')) {
            restyleExistingMenu(cell);
            cell.dataset.samsActions = '1';
            return;
        }
        if (!cellLooksLikeActions(cell)) {
            return;
        }

        var nodes = Array.prototype.slice.call(cell.childNodes).filter(function (node) {
            return node.nodeType === 1 || (node.nodeType === 3 && textOf(node) !== '');
        });
        if (!nodes.length) {
            return;
        }

        var wrap = document.createElement('div');
        wrap.className = 'dropdown sams-row-actions';
        wrap.innerHTML =
            '<a href="#" class="dropdown-toggle sams-action-toggle" data-toggle="dropdown" aria-label="Actions" title="Actions">' +
            moreIcon() +
            '</a><ul class="dropdown-menu dropdown-menu-right sams-action-dropdown"></ul>';
        var menu = wrap.querySelector('.sams-action-dropdown');

        nodes.forEach(function (node) {
            var item = document.createElement('li');
            item.appendChild(node);
            menu.appendChild(item);
        });

        cell.innerHTML = '';
        cell.appendChild(wrap);
        cell.classList.add('sams-action-cell');
        cell.dataset.samsActions = '1';
    }

    function enhanceActionMenus(table) {
        var index = actionColumnIndex(table);
        Array.prototype.forEach.call(table.tBodies, function (tbody) {
            Array.prototype.forEach.call(tbody.rows, function (row) {
                var cell = index >= 0 ? row.cells[index] : row.cells[row.cells.length - 1];
                if (!cell) {
                    return;
                }
                if (index >= 0 || cellLooksLikeActions(cell) || cell.querySelector('.icons-list .dropdown')) {
                    convertActionCell(cell);
                }
            });
        });
    }

    function ensureShell(table) {
        var existing = table.closest('.sams-table-shell');
        if (existing) {
            return existing;
        }
        var shell = document.createElement('div');
        shell.className = 'sams-table-shell';
        var parent = table.parentNode;
        parent.insertBefore(shell, table);
        shell.appendChild(table);
        if (!table.parentNode.classList.contains('sams-table-scroll')) {
            var scroll = document.createElement('div');
            scroll.className = 'sams-table-scroll';
            shell.appendChild(scroll);
            scroll.appendChild(table);
        }
        return shell;
    }

    function addSearch(shell, table, onSearch) {
        if (shell.querySelector('.sams-table-toolbar')) {
            return;
        }
        var toolbar = document.createElement('div');
        toolbar.className = 'sams-table-toolbar';
        toolbar.innerHTML =
            '<div class="sams-table-search">' +
            '<i class="icon-search4"></i>' +
            '<input type="search" placeholder="Search" autocomplete="off" aria-label="Search table">' +
            '</div>';
        shell.insertBefore(toolbar, shell.firstChild);
        toolbar.querySelector('input').addEventListener('input', function (event) {
            onSearch(event.target.value.trim().toLowerCase());
        });
    }

    function addClientFooter(shell, table, state) {
        if (shell.querySelector('.sams-table-footer')) {
            return;
        }
        var footer = document.createElement('div');
        footer.className = 'sams-table-footer';
        footer.innerHTML =
            '<label class="sams-page-size">Rows per page ' +
            '<select aria-label="Rows per page"></select></label>' +
            '<div class="sams-page-range"></div>' +
            '<div class="sams-page-nav">' +
            '<button type="button" class="sams-page-btn sams-page-prev" aria-label="Previous page">‹</button>' +
            '<button type="button" class="sams-page-btn sams-page-next" aria-label="Next page">›</button>' +
            '</div>';
        var select = footer.querySelector('select');
        PAGE_SIZES.forEach(function (size) {
            var option = document.createElement('option');
            option.value = String(size);
            option.textContent = String(size);
            if (size === state.pageSize) {
                option.selected = true;
            }
            select.appendChild(option);
        });
        select.addEventListener('change', function () {
            state.pageSize = parseInt(select.value, 10) || 10;
            state.page = 1;
            renderClientTable(table, state);
        });
        footer.querySelector('.sams-page-prev').addEventListener('click', function () {
            if (state.page > 1) {
                state.page -= 1;
                renderClientTable(table, state);
            }
        });
        footer.querySelector('.sams-page-next').addEventListener('click', function () {
            state.page += 1;
            renderClientTable(table, state);
        });
        shell.appendChild(footer);
    }

    function dataRows(table) {
        return Array.prototype.filter.call(table.tBodies[0].rows, function (row) {
            return !row.classList.contains('sams-empty-filter');
        });
    }

    function renderClientTable(table, state) {
        var rows = dataRows(table);
        var matched = rows.filter(function (row) {
            if (!state.query) {
                return true;
            }
            return textOf(row).toLowerCase().indexOf(state.query) !== -1;
        });
        var total = matched.length;
        var pages = Math.max(1, Math.ceil(total / state.pageSize) || 1);
        if (state.page > pages) {
            state.page = pages;
        }
        var start = total === 0 ? 0 : (state.page - 1) * state.pageSize;
        var end = Math.min(start + state.pageSize, total);

        rows.forEach(function (row) {
            row.classList.add('sams-row-hidden');
        });
        matched.slice(start, end).forEach(function (row) {
            row.classList.remove('sams-row-hidden');
        });

        var empty = table.tBodies[0].querySelector('.sams-empty-filter');
        if (total === 0 && rows.length > 0) {
            if (!empty) {
                empty = document.createElement('tr');
                empty.className = 'sams-empty-filter';
                empty.innerHTML = '<td colspan="' + headerCells(table).length + '">No matching records</td>';
                table.tBodies[0].appendChild(empty);
            }
            empty.classList.remove('sams-row-hidden');
        } else if (empty) {
            empty.parentNode.removeChild(empty);
        }

        var shell = table.closest('.sams-table-shell');
        if (!shell) {
            return;
        }
        var range = shell.querySelector('.sams-page-range');
        var prev = shell.querySelector('.sams-page-prev');
        var next = shell.querySelector('.sams-page-next');
        if (range) {
            range.textContent = total === 0 ? '0 of 0' : (start + 1) + '–' + end + ' of ' + total;
        }
        if (prev) {
            prev.classList.toggle('is-disabled', state.page <= 1);
        }
        if (next) {
            next.classList.toggle('is-disabled', state.page >= pages || total === 0);
        }
    }

    function filterCurrentPage(table, query) {
        var rows = dataRows(table);
        var visible = 0;
        rows.forEach(function (row) {
            var match = !query || textOf(row).toLowerCase().indexOf(query) !== -1;
            row.classList.toggle('sams-row-hidden', !match);
            if (match) {
                visible += 1;
            }
        });
        var empty = table.tBodies[0].querySelector('.sams-empty-filter');
        if (visible === 0 && rows.length > 0) {
            if (!empty) {
                empty = document.createElement('tr');
                empty.className = 'sams-empty-filter';
                empty.innerHTML = '<td colspan="' + headerCells(table).length + '">No matching records on this page</td>';
                table.tBodies[0].appendChild(empty);
            }
        } else if (empty) {
            empty.parentNode.removeChild(empty);
        }
    }

    function restyleDataTable(table) {
        var $table = $(table);
        var $wrapper = $table.closest('.dataTables_wrapper');
        if (!$wrapper.length) {
            return;
        }
        $wrapper.addClass('sams-dt-wrapper');
        table.classList.add('sams-table');

        $wrapper.find('.dataTables_filter input').attr('placeholder', 'Search');
        $wrapper.find('.dataTables_length span').text('Rows per page');
        $wrapper.find('.dataTables_length select').each(function () {
            if ($(this).hasClass('select2-hidden-accessible')) {
                $(this).select2('destroy');
            }
        });

        var pager = laravelPager(table);
        if (pager) {
            var api = $table.DataTable();
            if (api.page.len() !== -1) {
                api.page.len(-1).draw(false);
            }
            $wrapper.find('.dataTables_paginate, .dataTables_length, .dataTables_info').hide();
            if (pager.parentNode !== $wrapper[0]) {
                $wrapper.append(pager);
            }
        } else {
            $wrapper.find('.dataTables_paginate .paginate_button').each(function () {
                var $btn = $(this);
                if ($btn.hasClass('previous')) {
                    $btn.html('‹');
                }
                if ($btn.hasClass('next')) {
                    $btn.html('›');
                }
            });
        }

        enhanceActionMenus(table);
    }

    function enhanceListingTable(table) {
        if (shouldSkipTable(table)) {
            if (table && isDataTable(table)) {
                restyleDataTable(table);
                table.dataset.samsReady = '1';
            }
            return;
        }

        table.classList.add('sams-table');
        enhanceActionMenus(table);

        if (isDataTable(table)) {
            restyleDataTable(table);
            table.dataset.samsReady = '1';
            return;
        }

        var pager = laravelPager(table);
        var shell = ensureShell(table);
        var state = {
            query: '',
            page: 1,
            pageSize: 10
        };

        if (!hasExistingSearch(table)) {
            addSearch(shell, table, function (query) {
                state.query = query;
                state.page = 1;
                if (pager) {
                    filterCurrentPage(table, query);
                } else {
                    renderClientTable(table, state);
                }
            });
        }

        if (!pager) {
            addClientFooter(shell, table, state);
            renderClientTable(table, state);
        } else if (pager.parentNode !== shell) {
            shell.appendChild(pager);
        }

        table.dataset.samsReady = '1';
    }

    function enhanceAll() {
        var tables = document.querySelectorAll('.content table, .panel table, #discount-request-results table');
        Array.prototype.forEach.call(tables, function (table) {
            if (table.dataset.samsReady === '1') {
                enhanceActionMenus(table);
                return;
            }
            enhanceListingTable(table);
        });
    }

    function placeOpenMenu(dropdown) {
        var toggle = dropdown.querySelector('.sams-action-toggle, .dropdown-toggle');
        var menu = dropdown.querySelector('.dropdown-menu');
        if (!toggle || !menu) {
            return;
        }
        var rect = toggle.getBoundingClientRect();
        menu.style.position = 'fixed';
        menu.style.top = rect.bottom + 4 + 'px';
        menu.style.left = Math.max(8, rect.right - menu.offsetWidth) + 'px';
        menu.style.right = 'auto';
        menu.style.zIndex = '2000';
    }

    $(function () {
        $(document).on('draw.dt', function (event) {
            var table = event.target;
            if (!table || table.tagName !== 'TABLE' || table.dataset.samsDrawing === '1') {
                return;
            }
            table.dataset.samsDrawing = '1';
            enhanceActionMenus(table);
            restyleDataTable(table);
            table.dataset.samsReady = '1';
            table.dataset.samsDrawing = '';
        });

        enhanceAll();

        $(document).ajaxComplete(function () {
            enhanceAll();
        });

        $(document).on('shown.bs.dropdown', '.content table .dropdown', function () {
            placeOpenMenu(this);
        });

        $(window).on('scroll resize', function () {
            $('.content table .dropdown.open').each(function () {
                placeOpenMenu(this);
            });
        });
    });

    var results = document.getElementById('discount-request-results');
    if (results && window.MutationObserver) {
        new MutationObserver(function () {
            enhanceAll();
        }).observe(results, { childList: true, subtree: true });
    }
})(jQuery);
