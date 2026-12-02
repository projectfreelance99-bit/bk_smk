(function (window, document, $) {
    "use strict";
    $(function () {
        var config = window.siswaIndexConfig || {};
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
                      { orderable: false, targets: [1, 6] },
                      { searchable: false, targets: [0, 1, 6] },
                  ],
              });
        function filter() {
            table.search($("#swFilterKeyword").val() || "");
            table.column(3).search($("#swFilterKelas").val() || "");
            table.column(4).search($("#swFilterJK").val() || "");
            table.draw();
        }
        $("#swFilterKeyword").on("input", filter);
        $("#swFilterKelas, #swFilterJK").on("change", filter);
        $("#swResetFilter").on("click", function () {
            $("#swFilterKeyword, #swFilterKelas, #swFilterJK").val("");
            table.search("");
            table.columns().search("");
            table.draw();
        });
        function setEdit(data) {
            $("#formEditSiswa").attr("action", config.updateUrl + "/" + data.id);
            $("#edit_id_siswa").val(data.id || "");
            $("#edit_nama_siswa").val(data.nama || "");
            $("#edit_id_kelas").val(data.kelas || "");
            $("#edit_no_ortu").val(data.no || "");
            $('input[name="jenis_kelamin"][id^="edit_"]')
                .prop("checked", false)
                .filter('[value="' + data.jk + '"]')
                .prop("checked", true);
        }
        $(document).on("click", ".btnEditSiswa", function () {
            setEdit({
                id: $(this).data("id"),
                nama: $(this).attr("data-nama"),
                kelas: $(this).data("kelas"),
                jk: $(this).data("jk"),
                no: $(this).attr("data-no"),
            });
        });
        $(document).on("click", ".btnDetailSiswa", function () {
            $("#detailNamaSiswa").text($(this).attr("data-nama") || "-");
            $("#detailKelasSiswa").text($(this).attr("data-kelas") || "-");
            $("#detailJkSiswa").text($(this).attr("data-jk") || "-");
            $("#detailNoSiswa").text($(this).attr("data-no") || "-");
        });
        if (config.oldModal === "tambah")
            new window.bootstrap.Modal(document.getElementById("modalTambahSiswa")).show();
        if (config.oldModal === "edit") {
            setEdit(config.oldEdit || {});
            new window.bootstrap.Modal(document.getElementById("modalEditSiswa")).show();
        }
    });
})(window, document, window.jQuery);
