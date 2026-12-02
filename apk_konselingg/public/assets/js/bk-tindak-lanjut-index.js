(function (window, document, $) {
    "use strict";
    $(function () {
        var config = window.tindakLanjutIndexConfig || {};
        var table = $.fn.DataTable.isDataTable("#swTable")
            ? $("#swTable").DataTable()
            : $("#swTable").DataTable({
                  processing: true,
                  serverSide: true,
                  deferRender: true,
                  ajax: window.serverSideDataTableAjax(config.dataUrl, "#swTable"),
                  autoWidth: false,
                  responsive: false,
                  language: {
                      lengthMenu: "_MENU_ / halaman",
                      info: "_START_–_END_ dari _TOTAL_",
                      infoEmpty: "0 data",
                      zeroRecords: "Data tidak ditemukan",
                      paginate: { previous: "‹", next: "›" },
                  },
                  columnDefs: [
                      { orderable: false, targets: [1, 7] },
                      { searchable: false, targets: [0, 1, 7] },
                  ],
              });
        function filter() {
            table.search($("#swFilterKeyword").val() || "");
            table.column(6).search($("#swFilterStatus").val() || "");
            table.draw();
        }
        $("#swFilterKeyword").on("input", filter);
        $("#swFilterStatus").on("change", filter);
        $("#swResetFilter").on("click", function () {
            $("#swFilterKeyword,#swFilterStatus").val("");
            table.search("");
            table.columns().search("");
            table.draw();
        });
        function setEdit(data) {
            $("#formEditTindakLanjut").attr("action", config.updateUrl + "/" + data.id);
            $("#edit_id_tindak_lanjut").val(data.id || "");
            $("#edit_id_konseling").val(data.konseling || "");
            $("#edit_tanggal_monitoring").val(data.tanggal || "");
            $("#edit_status").val(data.status || "proses");
            $("#edit_tindakan").val(data.tindakan || "");
            $("#edit_hasil_monitoring").val(data.hasil || "");
        }
        $(document).on("click", ".btnEditTindakLanjut", function () {
            setEdit({
                id: $(this).data("id"),
                konseling: $(this).data("konseling"),
                tanggal: $(this).attr("data-tanggal"),
                status: $(this).attr("data-status"),
                tindakan: $(this).attr("data-tindakan"),
                hasil: $(this).attr("data-hasil"),
            });
        });
        $(document).on("click", ".btnDetailTindakLanjut", function () {
            var status = $(this).attr("data-status") || "-";
            var date = ($(this).attr("data-tanggal") || "").split("-");
            $("#detailTlSiswa").text($(this).attr("data-siswa") || "-");
            $("#detailTlKelas").text($(this).attr("data-kelas") || "-");
            $("#detailTlTanggal").text(date.length === 3 ? date[2] + "/" + date[1] + "/" + date[0] : "-");
            $("#detailTlTindakan").text($(this).attr("data-tindakan") || "-");
            $("#detailTlHasil").text($(this).attr("data-hasil") || "-");
            $("#detailTlStatus")
                .text(status)
                .removeClass("is-process is-finished")
                .addClass(status.toLowerCase() === "selesai" ? "is-finished" : "is-process");
        });
        if (config.oldModal === "tambah" || config.openModal === "create") {
            if (config.selectedKonseling) $("#create_id_konseling").val(config.selectedKonseling);
            new window.bootstrap.Modal(document.getElementById("modalTambahTindakLanjut")).show();
        }
        if (config.oldModal === "edit") {
            setEdit(config.oldEdit || {});
            new window.bootstrap.Modal(document.getElementById("modalEditTindakLanjut")).show();
        }
    });
})(window, document, window.jQuery);
