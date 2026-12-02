(function () {
    'use strict';

    function makeScrollable(container) {
        if (!container) {
            return;
        }

        container.setAttribute('role', 'region');
        container.setAttribute('tabindex', '0');

        if (!container.hasAttribute('aria-label')) {
            container.setAttribute('aria-label', 'Tabel data, geser secara horizontal untuk melihat kolom lainnya');
        }
    }

    function enhanceTables() {
        document.querySelectorAll('.sw-table-wrap, .table-responsive, .app-table-scroll')
            .forEach(makeScrollable);

        document.querySelectorAll('.main-panel table').forEach(function (table) {
            if (table.classList.contains('sw-detail-table')) {
                return;
            }

            prepareCardTable(table);

            if (table.closest('.sw-table-wrap, .table-responsive, .app-table-scroll')) {
                return;
            }

            var wrapper = document.createElement('div');
            wrapper.className = 'app-table-scroll';
            table.parentNode.insertBefore(wrapper, table);
            wrapper.appendChild(table);
            makeScrollable(wrapper);
        });
    }

    function prepareCardTable(table) {
        var headers = Array.prototype.map.call(
            table.querySelectorAll('thead th'),
            function (header) {
                return header.textContent.replace(/\s+/g, ' ').trim();
            }
        );

        if (!headers.length || !table.querySelector('tbody')) {
            return;
        }

        table.classList.add('sibk-card-table');

        table.querySelectorAll('tbody tr').forEach(function (row) {
            var cells = row.querySelectorAll('td');

            cells.forEach(function (cell, index) {
                var label = headers[index] || '';

                if (!label && index === cells.length - 1 && cells.length > 1) {
                    label = 'Aksi';
                }

                if (cell.hasAttribute('colspan') || cell.classList.contains('dataTables_empty')) {
                    label = '';
                }

                cell.setAttribute('data-label', label);
            });
        });
    }

    // This script is loaded after the page markup, so tables are enhanced before
    // individual page scripts initialise DataTables.
    enhanceTables();

    if (window.jQuery) {
        window.jQuery(document).on('draw.dt', function (event) {
            var table = event.target && event.target.tagName === 'TABLE'
                ? event.target
                : null;

            if (table && !table.classList.contains('sw-detail-table')) {
                prepareCardTable(table);
            }
        });
    }

    document.addEventListener('shown.bs.modal', function (event) {
        var firstInvalid = event.target.querySelector('.is-invalid');
        var firstField = event.target.querySelector('input:not([type="hidden"]), select, textarea');
        var target = firstInvalid || firstField;

        if (target && typeof target.focus === 'function') {
            target.focus({ preventScroll: true });
        }
    });
})();
