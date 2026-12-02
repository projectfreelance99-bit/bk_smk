(function (window, $) {
    "use strict";

    $(function () {
        if (!document.getElementById("laporanTable") || $.fn.DataTable.isDataTable("#laporanTable")) {
            return;
        }

        $("#laporanTable").DataTable({
            pageLength: 10,
            lengthMenu: [10, 25, 50, 100],
            ordering: false,
            autoWidth: false,
            responsive: false,
            language: {
                lengthMenu: "_MENU_ / halaman",
                info: "_START_–_END_ dari _TOTAL_ data",
                infoEmpty: "0 data",
                zeroRecords: "Data laporan tidak ditemukan",
                paginate: { previous: "‹", next: "›" },
            },
        });
    });
})(window, window.jQuery);
