(function (window, document, $) {
    "use strict";

    $(function () {
        var config = window.konselingIndexConfig || {};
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
                      infoFiltered: "(dari _MAX_)",
                      zeroRecords: "Data tidak ditemukan",
                      paginate: { previous: "‹", next: "›" },
                  },
                  columnDefs: [
                      { orderable: false, targets: [5, 8] },
                      { searchable: false, targets: [0, 5, 8] },
                  ],
              });

        function applyFilter() {
            table.search($("#swFilterKeyword").val() || "");
            table.column(7).search($("#swFilterStatus").val() || "");
            table.column(3).search($("#swFilterJenis").val() || "");
            table.draw();
        }

        $("#swFilterKeyword").on("input", applyFilter);
        $("#swFilterStatus, #swFilterJenis").on("change", applyFilter);
        $("#swResetFilter").on("click", function () {
            $("#swFilterKeyword, #swFilterStatus, #swFilterJenis").val("");
            table.search("");
            table.columns().search("");
            table.draw();
        });

        function selectedOption(id) {
            var element = document.getElementById(id);
            return element && element.options ? element.options[element.selectedIndex] : null;
        }

        function fillStudent(prefix) {
            var option = selectedOption(prefix + "id_siswa");
            $("#" + prefix + "kelas").val(option ? option.dataset.kelas || "" : "");

            var mode = document.getElementById(prefix + "whatsapp_mode");
            var number = document.getElementById(prefix + "no_ortu");
            if (!number) return;

            if (!mode || mode.value === "otomatis") {
                number.value = option ? option.dataset.wa || "" : "";
                number.readOnly = true;
            }
        }

        function applyWhatsappMode(prefix) {
            var mode = document.getElementById(prefix + "whatsapp_mode");
            var number = document.getElementById(prefix + "no_ortu");
            var help = document.getElementById(prefix + "whatsapp_help");
            if (!mode || !number) return;

            var manual = mode.value === "manual";
            number.readOnly = !manual;
            if (!manual) fillStudent(prefix);
            if (help) {
                help.textContent = manual
                    ? "Nomor manual hanya digunakan untuk pengiriman ini."
                    : "Nomor diambil otomatis dari data siswa yang dipilih.";
            }
            if (manual) number.focus();
        }

        function fillViolation(prefix) {
            var option = selectedOption(prefix + "id_kategori");
            $("#" + prefix + "poin").val(option ? option.dataset.poin || "" : "");
        }

        function initViolationSearch(prefix, modalSelector) {
            var select = $("#" + prefix + "id_kategori");
            if (!select.length || !$.fn.select2 || select.hasClass("select2-hidden-accessible")) return;

            select.select2({
                theme: "bootstrap",
                width: "100%",
                placeholder: select.data("placeholder") || "Cari atau pilih pelanggaran",
                allowClear: true,
                dropdownParent: modalSelector ? $(modalSelector) : $(document.body),
                language: {
                    noResults: function () {
                        return "Pelanggaran tidak ditemukan";
                    },
                    searching: function () {
                        return "Mencari...";
                    },
                },
            });

            select.on("select2:open", function () {
                $(".select2-container--open .select2-search__field")
                    .attr("placeholder", "Ketik nama pelanggaran...")
                    .attr("aria-label", "Cari jenis pelanggaran");
            });
        }

        initViolationSearch("create_", "#modalTambahKonseling");
        initViolationSearch("edit_", "#modalEditKonseling");

        function setEditForm(data) {
            $("#formEditKonseling").attr("action", config.updateUrl + "/" + data.id);
            $("#edit_id_konseling").val(data.id || "");
            $("#edit_id_siswa").val(data.siswa || "");
            $("#edit_id_kategori").val(data.kategori || "").trigger("change.select2");
            $("#edit_tanggal").val(data.tanggal || "");
            $("#edit_status_kasus").val(data.status || "proses");
            $("#edit_hasil_konseling").val(data.hasil || "");
            fillStudent("edit_");
            fillViolation("edit_");
        }

        $("#create_id_siswa").on("change", function () {
            fillStudent("create_");
        });
        $("#create_id_kategori").on("change", function () {
            fillViolation("create_");
        });
        $("#create_whatsapp_mode").on("change", function () {
            applyWhatsappMode("create_");
        });
        $("#edit_id_siswa").on("change", function () {
            fillStudent("edit_");
        });
        $("#edit_id_kategori").on("change", function () {
            fillViolation("edit_");
        });
        $("#modalTambahKonseling").on("shown.bs.modal", function () {
            fillStudent("create_");
            fillViolation("create_");
            applyWhatsappMode("create_");
        });

        $(document).on("click", ".btnEditKonseling", function () {
            setEditForm({
                id: $(this).data("id"),
                siswa: $(this).data("siswa"),
                kategori: $(this).data("kategori"),
                tanggal: $(this).data("tanggal"),
                status: $(this).data("status"),
                hasil: $(this).data("hasil"),
            });
        });

        $(document).on("click", ".btnDetailKonseling", function () {
            var status = String($(this).data("status") || "-");
            var rawDate = String($(this).data("tanggal") || "");
            var dateParts = rawDate.split("-");
            var displayDate =
                dateParts.length === 3 ? dateParts[2] + "/" + dateParts[1] + "/" + dateParts[0] : rawDate || "-";

            $("#detailNama").text($(this).data("nama") || "-");
            $("#detailKelas").text($(this).data("kelas") || "-");
            $("#detailTanggal").text(displayDate);
            $("#detailGuru").text($(this).data("guru") || "-");
            $("#detailPelanggaran").text($(this).data("pelanggaran") || "-");
            $("#detailPoin").text(($(this).data("poin") || 0) + " Point");
            $("#detailWa").text($(this).data("wa") || "-");
            $("#detailHasil").text($(this).data("hasil") || "-");
            $("#detailStatus")
                .text(status)
                .removeClass("is-process is-finished")
                .addClass(status.toLowerCase() === "selesai" ? "is-finished" : "is-process");
        });

        function selectedWhatsappContent() {
            var selectedId = String($("#waTemplateSelect").val() || "");
            return (config.whatsappTemplates || {})[selectedId] || config.whatsappSystemTemplate || "";
        }

        $("#waTemplateSelect").on("change", function () {
            $("#waCustomMessage").val(selectedWhatsappContent());
        });

        $(document).on("click", ".btnSendWhatsapp", function () {
            $("#formKirimWhatsapp").attr("action", config.whatsappUrl + "/" + $(this).data("id") + "/whatsapp");
            $("#waRecipientName").text($(this).data("siswa") || "-");
            $("#waRecipientNumber").text($(this).data("nomor") || "-");
            $("#waCustomMessage").val(selectedWhatsappContent());
        });

        if (config.oldModal === "tambah") {
            fillStudent("create_");
            fillViolation("create_");
            applyWhatsappMode("create_");
            new window.bootstrap.Modal(document.getElementById("modalTambahKonseling")).show();
        }

        if (config.oldModal === "edit") {
            setEditForm(config.oldEdit || {});
            new window.bootstrap.Modal(document.getElementById("modalEditKonseling")).show();
        }
    });
})(window, document, window.jQuery);
