(function (document, $) {
    "use strict";

    function selectedOption(select) {
        return select && select.options ? select.options[select.selectedIndex] : null;
    }

    function fillStudent() {
        var option = selectedOption(document.getElementById("id_siswa"));
        document.getElementById("kelas").value = option ? option.dataset.kelas || "" : "";
        var mode = document.getElementById("whatsapp_mode");
        var number = document.getElementById("no_ortu");
        if (!number) return;
        if (!mode || mode.value === "otomatis") {
            number.value = option ? option.dataset.wa || "" : "";
            number.readOnly = true;
        }
    }

    function applyWhatsappMode() {
        var mode = document.getElementById("whatsapp_mode");
        var number = document.getElementById("no_ortu");
        var help = document.getElementById("whatsapp_help");
        if (!mode || !number) return;
        var manual = mode.value === "manual";
        number.readOnly = !manual;
        if (!manual) fillStudent();
        if (help) {
            help.textContent = manual
                ? "Nomor manual hanya digunakan untuk pengiriman ini."
                : "Nomor diambil otomatis dari data siswa yang dipilih.";
        }
    }

    function fillViolation() {
        var option = selectedOption(document.getElementById("id_kategori"));
        document.getElementById("poin").value = option ? option.dataset.poin || "" : "";
    }

    function initViolationSearch() {
        var select = $("#id_kategori");
        if (!select.length || !$.fn.select2 || select.hasClass("select2-hidden-accessible")) return;

        select.select2({
            theme: "bootstrap",
            width: "100%",
            placeholder: select.data("placeholder") || "Cari atau pilih pelanggaran",
            allowClear: true,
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

    document.addEventListener("DOMContentLoaded", function () {
        initViolationSearch();
        document.getElementById("id_siswa").addEventListener("change", fillStudent);
        document.getElementById("id_kategori").addEventListener("change", fillViolation);
        var mode = document.getElementById("whatsapp_mode");
        if (mode) mode.addEventListener("change", applyWhatsappMode);
        fillStudent();
        fillViolation();
        applyWhatsappMode();
    });
})(document, window.jQuery);
