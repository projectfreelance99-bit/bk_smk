(function (window, document) {
    "use strict";
    document.addEventListener("DOMContentLoaded", function () {
        var c = window.templateWhatsappConfig || {};
        document.querySelectorAll(".wa-variable").forEach(function (button) {
            button.addEventListener("click", function () {
                var value = button.dataset.copy || "";
                if (navigator.clipboard && navigator.clipboard.writeText) navigator.clipboard.writeText(value);
                var original = button.textContent;
                button.textContent = "Tersalin";
                window.setTimeout(function () {
                    button.textContent = original;
                }, 900);
            });
        });
        document.querySelectorAll(".btnLoadDefault").forEach(function (button) {
            button.addEventListener("click", function () {
                var target = document.querySelector(button.dataset.target);
                if (!target) return;

                if (!target.value) {
                    target.value = c.defaultTemplate || "";
                    target.focus();
                    return;
                }

                window.Swal.fire({
                    icon: "question",
                    title: "Ganti Isi Pesan?",
                    text: "Isi pesan saat ini akan diganti dengan format contoh.",
                    showCancelButton: true,
                    confirmButtonText: "Ya, Ganti",
                    cancelButtonText: "Batal",
                    confirmButtonColor: "#0f8f99",
                    reverseButtons: true,
                }).then(function (result) {
                    if (!result.isConfirmed) return;
                    target.value = c.defaultTemplate || "";
                    target.focus();
                });
            });
        });
        function fillEdit(id, fallback) {
            var data = (c.templates || {})[id] || fallback;
            if (!data) return;
            document.getElementById("formEditTemplate").action = c.updateUrl + "/" + data.id_template;
            document.getElementById("edit_id_template").value = data.id_template || "";
            document.getElementById("edit_nama_template").value = data.nama_template || "";
            document.getElementById("edit_isi_pesan").value = data.isi_pesan || "";
            document.getElementById("edit_is_default").checked = Boolean(Number(data.is_default));
        }
        document.querySelectorAll(".btnEditTemplate").forEach(function (button) {
            button.addEventListener("click", function () {
                fillEdit(button.dataset.id);
            });
        });
        if (c.oldModal === "tambah") new window.bootstrap.Modal(document.getElementById("modalTambahTemplate")).show();
        if (c.oldModal === "edit") {
            fillEdit(c.oldEdit.id_template, c.oldEdit);
            new window.bootstrap.Modal(document.getElementById("modalEditTemplate")).show();
        }
    });
})(window, document);
