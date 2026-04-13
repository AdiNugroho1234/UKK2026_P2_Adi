document.addEventListener("DOMContentLoaded", function () {
    const roleSelect = document.getElementById("roleSelect");
    const shiftSelect = document.getElementById("shiftSelect");
    const shiftBox = document.getElementById("shiftBox");
    const statusSelect = document.getElementById("statusSelect");
    const statusHidden = document.getElementById("statusHidden");

    function toggleShift() {
        let role = roleSelect.value;

        if (role === "petugas") {
            // SHIFT tampil
            shiftBox.style.display = "block";
            shiftSelect.disabled = false;
            shiftSelect.setAttribute("name", "shift");

            // STATUS readonly
            statusSelect.disabled = true;
        } else {
            // SHIFT hilang
            shiftBox.style.display = "none";
            shiftSelect.disabled = true;
            shiftSelect.removeAttribute("name");

            // STATUS bisa dipakai
            statusSelect.disabled = false;
        }

        updateStatusPreview();
    }

    function updateStatusPreview() {
        let role = roleSelect.value;

        // ❗ kalau bukan petugas, jangan auto ubah
        if (role !== "petugas") {
            statusHidden.value = statusSelect.value;
            return;
        }

        let shift = shiftSelect.value;
        let hour = new Date().getHours();

        let status = "nonaktif";

        if (shift === "pagi") {
            status = hour >= 6 && hour < 14 ? "aktif" : "nonaktif";
        } else if (shift === "siang") {
            status = hour >= 14 && hour < 22 ? "aktif" : "nonaktif";
        } else if (shift === "malam") {
            status = hour >= 22 || hour < 6 ? "aktif" : "nonaktif";
        }

        statusSelect.value = status;
        statusHidden.value = status;
    }

    // kalau admin/owner ubah manual
    statusSelect.addEventListener("change", function () {
        statusHidden.value = this.value;
    });

    roleSelect.addEventListener("change", toggleShift);
    shiftSelect.addEventListener("change", updateStatusPreview);

    // INIT
    toggleShift();
    updateStatusPreview();

    
});

