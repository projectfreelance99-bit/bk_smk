(function (window, document, $) {
    'use strict';

    window.serverSideDataTableAjax = function (url, tableSelector) {
        return {
            url: url,
            type: 'GET',
            dataSrc: function (json) {
                var expectedCells = document.querySelectorAll(tableSelector + ' thead th').length;
                var body = document.createElement('tbody');
                body.innerHTML = json.html || '';

                return Array.prototype.map.call(body.querySelectorAll('tr'), function (row) {
                    return Array.prototype.map.call(row.children, function (cell) {
                        return cell.innerHTML;
                    });
                }).filter(function (cells) {
                    return cells.length === expectedCells;
                });
            },
            error: function (xhr) {
                if (window.console) {
                    console.error('Gagal memuat data tabel.', xhr.responseText || xhr.statusText);
                }
            }
        };
    };
})(window, document, window.jQuery);
