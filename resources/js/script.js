$(document).ready(function () {
    $("#barangTable").DataTable({
        pageLength: 10,
        lengthMenu: [10, 20, 50, 100],
        language: {
            search: "🔍 Cari:",
            lengthMenu: "Tampilkan _MENU_ data per halaman",
            info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
            infoEmpty: "Menampilkan 0 data",
            infoFiltered: "(difilter dari _MAX_ total data)",
            paginate: {
                previous: "‹ Sebelumnya",
                next: "Berikutnya ›",
            },
            zeroRecords: "Tidak ada data yang cocok, coba refresh halaman",
            emptyTable: "Tidak ada data tersedia, coba refresh halaman",
        },
        order: [[0, "asc"]],
        responsive: true,
    });
});
