<?php
// Koneksi ke database
$servername = "localhost";
$username = "root";
$password = "asrafarya";
$dbname = "tgsmenu";

// Membuat koneksi
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Fungsi untuk menambah data
if (isset($_POST['create'])) {
    $kd_barang = intval($_POST['kd_barang']);
    $nm_barang = trim($_POST['nm_barang']);
    $jumlah = intval($_POST['jumlah']);
    $satuan = trim($_POST['satuan']);
    $harga = floatval($_POST['harga']);
    $total = floatval($_POST['total']);


    // Cek apakah kode barang sudah ada sebelum INSERT
    $cek = $conn->prepare("SELECT COUNT(*) FROM barang WHERE kd_barang = ?");
    $cek->bind_param("i", $kd_barang);
    $cek->execute();
    $cek->bind_result($count);
    $cek->fetch();
    $cek->close();

    if ($count > 0) {
        echo "<script>alert('Kode barang sudah ada!'); window.history.back();</script>";
    } else {
        // Jalankan query INSERT hanya jika kode barang belum ada
        $stmt = $conn->prepare("INSERT INTO barang (kd_barang, nm_barang, jumlah, satuan, harga, total) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isisis", $kd_barang, $nm_barang, $jumlah, $satuan, $harga, $total);

        if ($stmt->execute()) {
            echo "<script>alert('Data berhasil ditambahkan.'); window.location='table.php';</script>";
        } else {
            echo "<script>alert('Gagal menambahkan data!'); window.history.back();</script>";
        }
        $stmt->close();
    }
}


// Fungsi untuk menghapus data
if (isset($_GET['delete'])) {
    $kd_barang = $_GET['delete']; // Ambil kd_barang dari URL

    $stmt = $conn->prepare("DELETE FROM barang WHERE kd_barang = ?");
    $stmt->bind_param("s", $kd_barang);

    if ($stmt->execute()) {
        echo "<script>alert('Data berhasil dihapus!'); window.location='table.php';</script>";
    } else {
        echo "Error: " . $stmt->error;
    }
    
    $stmt->close();
}


// Debug: Periksa apakah request diterima
if ($debug_mode) {
    file_put_contents("debug_log.txt", print_r($_POST, true), FILE_APPEND);
}
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['kd_barang'])) {
    $kd_barang = $_POST["kd_barang"];
    
    // Pastikan hanya kolom yang diperbolehkan yang diupdate
    $allowed_fields = ['nm_barang', 'jumlah', 'satuan', 'harga', 'total'];
    $updates = [];

    foreach ($allowed_fields as $field) {
        if (isset($_POST[$field])) {
            $updates[] = "$field = '" . $conn->real_escape_string($_POST[$field]) . "'";
        }
    }

    if (!empty($updates)) {
        $query = "UPDATE barang SET " . implode(", ", $updates) . " WHERE kd_barang = '$kd_barang'";
        
        // Debug: Simpan query untuk pengecekan
        file_put_contents("debug_log.txt", "\nQUERY: " . $query, FILE_APPEND);
        
        if ($conn->query($query) === TRUE) {
            echo "success";
            exit();
        } else {
            echo "error: " . $conn->error;
        }
    } else {
        echo "error: No valid fields to update";
    }
    exit;
}

// Ambil Semua Data
$data = $conn->query("SELECT * FROM barang ORDER BY kd_barang ASC");
if (!$data) {
  die("Query error: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD PHP Responsif</title>
    <style>
    body {
        font-family: Arial, sans-serif;
        margin: 20px;
        background-color: #f4f4f9;
        /* background-image: url('zyro-image.png'); */
        background-size: cover;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-height: 100vh;
    }

    .container {
        width: auto;
        max-width: 1200px;
        background: rgba(255, 255, 255, 0.31);
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .form-container {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .input-group {
        flex: 1;
        min-width: 45%;
    }
    .form-container input {
        width: 94%;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 4px;
    }

    .form-container select {
        width: 100%;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 4px;
    }

    .editing-cell {
        background-color:rgb(233, 250, 255); /* Warna latar belakang saat edit */
    }
    
    input {
        border: none;
        outline: none;
        background-color: transparent;
    }

    .btn-simpan {
        padding: 10px 15px;
        border: none;
        cursor: pointer;
        border-radius: 5px;
        color: white;
        background:rgb(67, 131, 251);
    }

    .btn-simpan:hover {
        background-color: #1e88e5;
    }

    .btn-batal {
        padding: 10px 23px;
        margin: 5px 0 0;
        border: none;
        cursor: pointer;
        border-radius: 5px;
        color: white;
        background: #dc3545;
    }

    .btn-batal:hover {
        background-color: #dc3545;
    }

    .btn-tambah {
        margin-top: 10px;
        padding: 10px 15px;
        border: none;
        cursor: pointer;
        border-radius: 5px;
        color: white;
        background: #28a745;
    }

    .btn-tambah:hover {
        background-color: #1e7e34;
    }

    .btn {
        width: 100%;
        padding: 10px;
        margin-top: 10px;
        border: none;
        background: #28a745;
        color: white;
        cursor: pointer;
        border-radius: 4px;
    }

    .btn:hover {
        background: #218838;
    }

    .btn-edit,
    .btn-delete {
        padding: 5px 10px;
        margin-bottom: 5px;
        text-decoration: none;
        border-radius: 5px;
        white-space: nowrap;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
    }

    .btn-cancel {
        padding: 5px 10px;
        margin-bottom: 5px;
        text-decoration: none;
        border-radius: 5px;
        white-space: nowrap;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
    }

    .btn-cancel {
        background: #dc3545;
    }

    .btn-cancel:hover {
        background: #c62828;
    }

    .btn-edit {
        background: #007bff;
    }

    .btn-edit:hover {
        background: rgb(0, 106, 219);
    }

    .btn-delete {
        background: #dc3545;
    }

    .btn-delete:hover {
        background: #c62828;
    }

    select {
        padding: 5px;
        font-size: 14px;
        border-radius: 5px;
        border: 1px solid #ccc;
        background-color: white;
        cursor: pointer;
        transition: 0.3s;
        appearance: none; /* Menghilangkan default dropdown browser */
    }

    select:focus {
        border-color: #007bff;
        outline: none;
        box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
    }

    table {
        border-collapse: collapse;
        margin-top: 20px;
        table-layout: fixed;
    }

    th, td {
        border: 1px solid #ddd;
        padding: 12px;
        text-align: center;
        word-wrap: break-word;
    }
    
    /* Tabel Responsif */
    @media (max-width: 600px) {
        .input-group {
            min-width: 100%;
        }
        
        #mainTable { 
            display: none; 
        }

        .responsive-tables {
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 100%;
        }

        .responsive-tables table {
            width: 100%;
            margin-bottom: 10px;
        }

        tr, td {
            align-items: center;
            justify-content: space-between;
            white-space: nowrap;
            font-size: 13px;
        }

        .btn-edit, .btn-delete {
            display: inline-block;
            width: auto;
            text-align: center;
            font-size: 14px;
        } 
    }
    
    @media (min-width: 601px) {
        .responsive-tables { 
            display: none; 
        }
    }
</style>
</head>
<body>
    <div class="container">
    <button id="btnTambah" onclick="btnTambah()" class="btn-tambah">+</button>
        <h2>Data Barang</h2>
        <div class="table-wrapper">
            <table id="mainTable">
                <thead>
                    <tr>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Jumlah</th>
                        <th>Satuan</th>
                        <th>Harga</th>
                        <th>Total</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                     <?php if ($data): ?>
                        <?php $i = 0; ?>
                        <?php while ($row = $data->fetch_assoc()) : ?>
                            <tr width="100%" style="background-color: <?= $i % 2 == 0 ? '#f9f9f9' : '#ffffff' ?>;">
                                <td class="kode-barang" width="10%" data-field="kd_barang" data-label="Kode Barang"><?= htmlspecialchars($row['kd_barang']) ?></td>
                                <td class="editable" width="30%" data-field="nm_barang" contenteditable="true" data-label="Nama Barang"><?= htmlspecialchars($row['nm_barang']) ?></td>
                                <td class="editable" width="10%" data-field="jumlah" contenteditable="true" data-label="Jumlah"><?= htmlspecialchars($row['jumlah']) ?></td>
                                <td class="editable" width="10%" data-field="satuan" contenteditable="true" data-label="Satuan"><?= htmlspecialchars($row['satuan']) ?></td>
                                <td class="editable" id="harga" width="10%" data-field="harga" contenteditable="true" data-label="Harga"><?= htmlspecialchars($row['harga']) ?></td>
                                <td class="editable" id="total" width="10%" data-field="total" contenteditable="true" data-label="Total"><?= htmlspecialchars($row['total']) ?></td>
                                <td width="20%" data-label="Aksi">
                                    <a class="btn-edit" href="?edit=<?= htmlspecialchars($row['kd_barang']) ?>">Edit</a> 
                                    <a class="btn-delete" href="?delete=<?= htmlspecialchars($row['kd_barang']) ?>" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                                </td>
                            </tr>
                            <?php $i++; ?>  
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="7">Tidak ada data ditemukan.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
            <!-- Table Mobile -->
             <div id="responsiveTable" class="responsive-tables"></div>
        </div>
    </div>
        <script>
            
       function splitTable() {
    let tableBody = document.getElementById("tableBody");
    let rows = tableBody.getElementsByTagName("tr");
    let responsiveContainer = document.getElementById("responsiveTable");

    // Bersihkan jika ada data sebelumnya
    responsiveContainer.innerHTML = "";

    // Buat tabel utama
    let table = document.createElement("table");

    // Dua thead jadikan satu
    table.innerHTML = `
        <thead>
            <tr><th colspan="2">Kode Barang</th><th colspan="2">Nama Barang</th><th rowspanz="2">Aksi</th></tr>
        </thead>
        <thead>
            <tr><th>Jumlah</th><th>Satuan</th><th>Harga</th><th>Total</th></tr>
        </thead>
        <tbody></tbody>
    `;

    let tbody = table.querySelector("tbody");

    // Tambahkan data selang-seling
    for (let i = 0; i < rows.length; i++) {
        let cells = rows[i].getElementsByTagName("td");

        let row1 = document.createElement("tr");
        let row2 = document.createElement("tr");

        row1.innerHTML = `<td colspan="2">${cells[0].innerText}</td><td colspan="2">${cells[1].innerText}</td>
                          <td rowspan="2"><a style="background-color: rgb(0, 102, 255);
                        text-decoration: none;
                        margin-bottom: 5px;
                        padding: 4px; 
                        border-radius: 5px;
                        white-space: nowrap;
                        display: flex;
                        align-items: center;
                        text-align: center;
                        text-size: auto;
                        justify-content: center;
                        color: white;" href="?edit=${cells[0].innerText}" onclick="isEditing();">Edit</a>
                        <a style="background-color: rgb(255, 0, 0);
                        text-decoration: none;
                        padding: 4px;
                        border-radius: 5px;
                        white-space: nowrap;
                        display: flex;
                        align-items: center;
                        text-align: center;
                        text-size: auto;
                        justify-content: center;
                        color: white;" href="?delete=${cells[0].innerText}" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a></td>`;
        row2.innerHTML = `<td>${cells[2].innerText}</td><td>${cells[3].innerText}</td><td>${cells[4].innerText}</td><td>${cells[5].innerText}</td>`;

        tbody.appendChild(row1);
        tbody.appendChild(row2);
    }
    // Tambahkan tabel ke dalam div
    responsiveContainer.appendChild(table);
}
// Panggil fungsi saat halaman dimuat
window.onload = splitTable;

        function hitungTotal() {
            let jumlah = parseFloat(document.getElementById('jumlah').value) || 0;
            let harga = parseFloat(document.getElementById('harga').value) || 0;
            document.getElementById('total').value = jumlah * harga;
        }
        document.addEventListener("DOMContentLoaded", function () {
            document.querySelectorAll(".editable[data-field='jumlah'], .editable[data-field='harga']").forEach(cell => {
                cell.addEventListener("input", function () {
            let row = this.closest("tr");
            let jumlah = parseFloat(row.querySelector("[data-field='jumlah']").innerText) || 0;
            let harga = parseFloat(row.querySelector("[data-field='harga']").innerText) || 0;
            row.querySelector("[data-field='total']").innerText = jumlah * harga;
        });
    });
            document.addEventListener("DOMContentLoaded", function () {
                let element = document.querySelector("[data-field='kd_barang']");
    if (element) {
        console.log("Elemen ditemukan:", element.innerText);
    } else {
        console.error("Elemen tidak ditemukan!");
    }
});
function isEditing() {
    // Aktifkan mode edit hanya setelah tombol Edit ditekan
    row.classList.add("editing");
    this.innerText = "Simpan";
    let deleteButton = row.querySelector(".btn-delete");
    let newCancelButton = document.createElement("a");
    newCancelButton.innerText = "Batal";
    newCancelButton.href = "?cancel=<?= htmlspecialchars($row['kd_barang']) ?>";
    newCancelButton.classList.add("btn-cancel");
    newCancelButton.classList.remove("btn-delete");

    deleteButton.replaceWith(newCancelButton); // Ganti tombol hapus dengan batal

    newCancelButton.addEventListener("click", function (e) {
    e.stopPropagation(); // Mencegah event bubbling

    let originalData = JSON.parse(row.dataset.originalData);

    // Kembalikan data sebelum diedit
    row.querySelector("[data-field='kd_barang']").innerText = originalData.kd_barang;
    row.querySelector("[data-field='nm_barang']").innerText = originalData.nm_barang;
    row.querySelector("[data-field='jumlah']").innerText = originalData.jumlah;
    row.querySelector("[data-field='satuan']").innerText = originalData.satuan;
    row.querySelector("[data-field='harga']").innerText = originalData.harga;
    row.querySelector("[data-field='total']").innerText = originalData.total;

    row.classList.remove("editing");
    let editButton = row.querySelector(".btn-edit");
    editButton.innerText = "Edit";
    // Kembalikan tombol "Batal" menjadi "Hapus"
    let restoreDeleteButton = document.createElement("a");
    restoreDeleteButton.innerText = "Hapus";
    restoreDeleteButton.classList.add("btn-delete");
    restoreDeleteButton.classList.remove("btn-cancel");

    newCancelButton.replaceWith(restoreDeleteButton); // Kembalikan tombol batal ke hapus

    restoreDeleteButton.addEventListener("click", function () {
        if (confirm("Apakah Anda yakin ingin menghapus data ini?")) {
            row.remove();
        }
    });
});
// Simpan data asli sebelum diedit
row.dataset.originalData = JSON.stringify({
    kd_barang: row.querySelector("[data-field='kd_barang']").innerText.trim(),
    nm_barang: row.querySelector("[data-field='nm_barang']").innerText.trim(),
    jumlah: row.querySelector("[data-field='jumlah']").innerText.trim(),
    satuan: row.querySelector("[data-field='satuan']").getAttribute("data-value") || 
            row.querySelector("[data-field='satuan']").innerText.trim(), // Gunakan data-value atau teks default
    harga: row.querySelector("[data-field='harga']").innerText.trim(),
    total: row.querySelector("[data-field='total']").innerText.trim()
});
    row.querySelectorAll(".editable").forEach(cell => {
        cell.setAttribute("contenteditable", "true");
        cell.classList.add("editing-cell");
    });
    // Ganti teks satuan menjadi dropdown (select)
    let satuanCell = row.querySelector("[data-field='satuan']");
    let currentSatuan = satuanCell.getAttribute("data-value") || satuanCell.innerText.trim();
    let select = document.createElement("select");
    // Tambahkan opsi dropdown
    satuanOptions.forEach(option => {
        let opt = document.createElement("option");
        opt.value = option;
        opt.textContent = option;
        if (option === currentSatuan) opt.selected = true;
        select.appendChild(opt);
    });

    satuanCell.innerHTML = "";
    satuanCell.appendChild(select);

    // Saat select kehilangan fokus, ubah kembali ke teks biasa
    select.addEventListener("blur", function () {
        let selectedSatuan = select.value;
        satuanCell.setAttribute("data-value", selectedSatuan);
        satuanCell.innerHTML = selectedSatuan;
    });

    select.focus();
    
} function simpanData() {
    // Simpan data ke database tanpa file terpisah
    let kd_barang = row.querySelector("[data-field='kd_barang']").innerText.trim();
    if (!kd_barang) {
        alert("Kode Barang tidak ditemukan!");
        return;
    }

    let data = { kd_barang };
    row.querySelectorAll(".editable").forEach(cell => {
        data[cell.dataset.field] = cell.innerText.trim();
    });

    console.log("Mengirim data:", data); // DEBUG: Periksa data sebelum dikirim

    fetch(window.location.href, { // Kirim ke file yang sama
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: new URLSearchParams(data).toString()
    })
    .then(response => response.text())
    .then(result => {
        console.log("Respon server:", result); // DEBUG: Cek respon dari PHP
        if (result.trim() === "success") {
            row.classList.remove("editing");
            this.innerText = "Edit";
            let cancelButton = row.querySelector(".btn-cancel");
            let restoreDeleteButton = document.createElement("a");
            restoreDeleteButton.innerText = "Hapus";
            restoreDeleteButton.href = "?cancel=<?= htmlspecialchars($row['kd_barang']) ?>";
            restoreDeleteButton.classList.add("btn-delete");
            restoreDeleteButton.classList.remove("btn-cancel");

            cancelButton.replaceWith(restoreDeleteButton);

            restoreDeleteButton.addEventListener("click", function () {
                if (confirm("Apakah Anda yakin ingin menghapus data ini?")) {
                    row.remove();
                }
            });
            row.querySelectorAll(".editable").forEach(cell => {
                cell.setAttribute("contenteditable", "false"); // Nonaktifkan edit
                cell.classList.remove("editing-cell");
            });
             // Ambil nilai satuan dari select dan ubah kembali ke teks biasa
            let satuanCell = row.querySelector("[data-field='satuan']");
            let selectedSatuan = satuanCell.querySelector("select").value;
            satuanCell.innerHTML = selectedSatuan;

    // Simpan perubahan ke server
    let data = {
        id: row.dataset.id,
        nama: row.querySelector("[data-field='nama']").innerText,
        satuan: selectedSatuan,
        jumlah: row.querySelector("[data-field='jumlah']").innerText,
        harga: row.querySelector("[data-field='harga']").innerText
    };
            
        } else {
            alert("Gagal menyimpan data!");
        }
    })
    .catch(error => console.error("Error:", error));
}
        const satuanOptions = ["Kg", "Liter", "Pcs"]; // Daftar satuan yang bisa dipilih

        document.querySelectorAll(".btn-edit").forEach(button => {
        let row = button.closest("tr");
        // Pastikan sel tidak bisa diedit saat halaman pertama kali dimuat
        row.querySelectorAll(".editable").forEach(cell => {
            cell.setAttribute("contenteditable", "false");
        });
        button.addEventListener("click", function (event) {
            event.preventDefault();
            let isEditing = row.classList.contains("editing");

        });
    });
});

            function btnTambah() {
                let tableBody = document.getElementById("tableBody");
                let newRow = document.createElement("tr");
                newRow.innerHTML = `
                    <td contenteditable="true" data-field="kd_barang"></td>
                    <td contenteditable="true" data-field="nm_barang"></td>
                    <td contenteditable="true" data-field="jumlah" oninput="hitungTotalBaris(this)"></td>
                    <td>
                        <select data-field="satuan">
                            <option value="kg">Kg</option>
                            <option value="liter">Liter</option>
                            <option value="pcs">Pcs</option>
                        </select>
                    </td>
                    <td contenteditable="true" data-field="harga" oninput="hitungTotalBaris(this)"></td>
                    <td contenteditable="true" data-field="total"></td>
                    <td>
                        <button class="btn-simpan">Simpan</button>
                        <button class="btn-batal">Batal</button>
                    </td>
                `;
                tableBody.appendChild(newRow);
                newRow.scrollIntoView({ behavior: "smooth", block: "end" });
                // Tambahkan event listener untuk tombol simpan
                newRow.querySelector(".btn-simpan").addEventListener("click", function () {
                    simpanData(newRow);
                });
                // Tambahkan event listener untuk tombol batal
                newRow.querySelector(".btn-batal").addEventListener("click", function () {
                    newRow.remove();
    
                splitTable();
            });
        }
    function hitungTotalBaris(input) {
        let row = input.closest("tr");
        let jumlah = parseFloat(row.querySelector("[data-field='jumlah']").innerText.replace(/[^0-9.]/g, "")) || 0;
        let harga = parseFloat(row.querySelector("[data-field='harga']").innerText.replace(/[^0-9.]/g, "")) || 0;
        row.querySelector("[data-field='total']").innerText = jumlah * harga;
    }
    function simpanData(row) {
        let formData = new FormData();
        formData.append("create", true);
        
        row.querySelectorAll("[data-field]").forEach(td => {
            if (td.tagName === "SELECT") {
                formData.append(td.getAttribute("data-field"), td.value);
            } else {
                formData.append(td.getAttribute("data-field"), td.innerText.trim());
            }
        });
    
        fetch(window.location.href, {
            method: "POST",
            body: formData
        })
        .then(response => response.text())
        .then(result => {
            if (result.includes("berhasil")) {
                alert("Data berhasil disimpan!");
                location.reload();
            } else {
                alert("Gagal menyimpan data!");
            }
        })
        .catch(error => console.error("Error:", error));
    }
    </script>
</body>
</html>