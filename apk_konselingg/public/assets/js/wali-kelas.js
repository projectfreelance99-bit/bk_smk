(function ($) {
    "use strict";

    $(function () {
        $(".wk-data-table").each(function () {
            if ($.fn.DataTable.isDataTable(this)) {
                return;
            }

            $(this).DataTable({
                autoWidth: false,
                lengthMenu: [10, 25, 50, 100],
                ordering: false,
                pageLength: 10,
                responsive: false,
                language: {
                    emptyTable: "Belum ada data untuk ditampilkan",
                    info: "_START_-_END_ dari _TOTAL_ data",
                    infoEmpty: "0 data",
                    lengthMenu: "_MENU_ / halaman",
                    search: "Cari:",
                    zeroRecords: "Data tidak ditemukan",
                    paginate: {
                        next: "Berikutnya",
                        previous: "Sebelumnya",
                    },
                },
            });
        });
    });
})(window.jQuery);
