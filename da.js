// Validasi sebelum submit
document.querySelector("form").addEventListener("submit", function (e) {
    const nama = document.getElementById("firstName").value.trim();
    const layanan = document.getElementById("service").value;
    const merk = document.getElementById("merk").value.trim();
    const telp = document.getElementById("phone").value.trim();
    const plat = document.getElementById("plat").value.trim();
    const pesan = document.getElementById("address").value.trim();
    const setuju = document.getElementById("terms").checked;

    if (!nama || !layanan || !merk || !telp || !plat || !pesan || !setuju) {
        alert("Harap isi semua data dan centang persetujuan sebelum mengirim.");
        e.preventDefault(); // mencegah submit jika tidak valid
    } else {
        const konfirmasi = confirm("Apakah Anda yakin ingin mengirim formulir?");
        if (!konfirmasi) {
            e.preventDefault();
        }
    }
});

// Validasi hanya angka untuk Nomor Telepon
document.getElementById("phone").addEventListener("input", function (e) {
    this.value = this.value.replace(/[^0-9]/g, ""); // hanya angka
});
