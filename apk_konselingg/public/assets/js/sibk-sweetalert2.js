(function (window, document) {
    "use strict";

    if (!window.Swal) return;

    var config = window.sibkSweetAlertConfig || {};
    var confirmColor = "#0f8f99";

    function cleanText(value) {
        return String(value || "").replace(/\s+/g, " ").trim();
    }

    function hideFallbackMessage(message) {
        var expected = cleanText(message);
        if (!expected) return;

        document.querySelectorAll(".alert, .sw-alert, .success-message, .error-message").forEach(function (element) {
            if (cleanText(element.textContent).indexOf(expected) !== -1) {
                element.hidden = true;
            }
        });
    }

    function successTitle(message) {
        var text = cleanText(message).toLowerCase();
        if (text.indexOf("whatsapp") !== -1 && text.indexOf("dikirim") !== -1) return "Pesan WhatsApp Terkirim";
        if (text.indexOf("ditambahkan") !== -1) return "Data Berhasil Ditambahkan";
        if (text.indexOf("diperbarui") !== -1 || text.indexOf("diubah") !== -1) return "Data Berhasil Diperbarui";
        if (text.indexOf("dihapus") !== -1) return "Data Berhasil Dihapus";
        return "Berhasil";
    }

    function queueFlashAlerts() {
        var alerts = [];

        if (config.loginSuccess) alerts.push({ icon: "success", title: "Login Berhasil", text: config.loginSuccess });
        if (config.logoutSuccess) alerts.push({ icon: "success", title: "Logout Berhasil", text: config.logoutSuccess });
        if (config.success) alerts.push({ icon: "success", title: successTitle(config.success), text: config.success });
        if (config.error) alerts.push({ icon: "error", title: "Proses Gagal", text: config.error });
        if (config.validationError) alerts.push({ icon: "error", title: "Login Gagal", text: config.validationError });

        alerts.forEach(function (alert) {
            hideFallbackMessage(alert.text);
        });

        if (!alerts.length) return;

        alerts.reduce(function (previous, alert) {
            return previous.then(function () {
                return window.Swal.fire({
                    icon: alert.icon,
                    title: alert.title,
                    text: alert.text,
                    confirmButtonText: "OK",
                    confirmButtonColor: confirmColor,
                });
            });
        }, Promise.resolve());
    }

    function deleteConfirmation(form) {
        return {
            icon: "warning",
            title: "Hapus Data?",
            text: form.dataset.confirmMessage || "Data yang dihapus tidak dapat dikembalikan.",
            confirmButtonText: "Ya, Hapus",
            cancelButtonText: "Batal",
            confirmButtonColor: "#dc3545",
        };
    }

    function logoutConfirmation() {
        return {
            icon: "question",
            title: "Logout dari SIBK?",
            text: "Sesi Anda akan diakhiri.",
            confirmButtonText: "Ya, Logout",
            cancelButtonText: "Batal",
            confirmButtonColor: confirmColor,
        };
    }

    function whatsappConfirmation() {
        var recipientElement = document.getElementById("waRecipientName");
        var recipient = cleanText(recipientElement ? recipientElement.textContent : "");
        return {
            icon: "question",
            title: "Kirim Pesan WhatsApp?",
            text: recipient && recipient !== "-" ? "Pesan akan dikirim kepada " + recipient + "." : "Pastikan isi pesan sudah benar.",
            confirmButtonText: "Ya, Kirim",
            cancelButtonText: "Periksa Lagi",
            confirmButtonColor: "#16a34a",
        };
    }

    function nativeSubmit(form, loadingTitle) {
        window.Swal.fire({
            title: loadingTitle,
            allowOutsideClick: false,
            allowEscapeKey: false,
            didOpen: function () {
                window.Swal.showLoading();
            },
        });
        window.HTMLFormElement.prototype.submit.call(form);
    }

    document.addEventListener("submit", function (event) {
        var form = event.target;
        if (!(form instanceof window.HTMLFormElement)) return;

        var action = String(form.action || "").replace(/\/$/, "");
        var logoutUrl = String(config.logoutUrl || "").replace(/\/$/, "");
        var methodOverride = form.querySelector('input[name="_method"]');
        var isDelete = methodOverride && String(methodOverride.value).toUpperCase() === "DELETE";
        var isLogout = logoutUrl && action === logoutUrl;
        var isWhatsapp = form.id === "formKirimWhatsapp";

        if (form.id === "loginForm") {
            event.preventDefault();
            nativeSubmit(form, "Memeriksa akun...");
            return;
        }

        var options = null;
        var loadingTitle = "Memproses...";

        if (isLogout) {
            options = logoutConfirmation();
            loadingTitle = "Memproses logout...";
        } else if (isDelete) {
            options = deleteConfirmation(form);
            loadingTitle = "Menghapus data...";
        } else if (isWhatsapp) {
            options = whatsappConfirmation();
            loadingTitle = "Mengirim pesan WhatsApp...";
        }

        if (!options) return;

        event.preventDefault();
        event.stopImmediatePropagation();

        window.Swal.fire(Object.assign(options, {
            showCancelButton: true,
            reverseButtons: true,
        })).then(function (result) {
            if (result.isConfirmed) {
                nativeSubmit(form, loadingTitle);
            }
        });
    }, true);

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", queueFlashAlerts);
    } else {
        queueFlashAlerts();
    }
})(window, document);
