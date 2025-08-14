<!DOCTYPE html>
<html lang="id">
<head>
<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "kasir";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$edit_data = null;

// Handle GET (edit)
if (isset($_GET['aksi']) && $_GET['aksi'] == "edit") {
    $id_edit = $_GET['id'];
    $sql_edit = "SELECT * FROM kasir WHERE id='$id_edit'";
    $result_edit = $conn->query($sql_edit);
    if ($result_edit->num_rows > 0) {
        $edit_data = $result_edit->fetch_assoc();
    }
}

// Handle POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $kode = mysqli_real_escape_string($conn, $_POST['kode']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $harga = str_replace(['Rp. ', '.'], '', $_POST['harga']);
    $harga = intval($harga);
    $quantity = intval($_POST['quantity']);
    $subtotal = $harga * $quantity;

    if (isset($_POST['id']) && $_POST['id'] != '') {
        $id2 = intval($_POST['id']);
        $sql = "UPDATE kasir SET kode='$kode', nama='$nama', harga='$harga', subtotal='$subtotal' WHERE id='$id2'";
        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('Data berhasil diubah!'); window.location = 'raka (1).php';</script>";
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    } else {
        $sql = "INSERT INTO kasir (kode, nama, harga, subtotal) VALUES ('$kode', '$nama', '$harga', '$subtotal')";
        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('Data berhasil ditambahkan!'); window.location = 'raka (1).php';</script>";
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    }
}

// Handle Delete
if (isset($_GET['aksi']) && $_GET['aksi'] == "hapus") {
    $id = $_GET['id'];
    $sql = "DELETE FROM kasir WHERE id='$id'";
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Data berhasil dihapus!'); window.location = 'raka (1).php';</script>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$sql = "SELECT * FROM kasir";
$result = $conn->query($sql);

$sql_total = "SELECT SUM(subtotal) AS total FROM kasir";
$result_total = $conn->query($sql_total);
$row_total = $result_total->fetch_assoc();
$grand_total = $row_total['total'] ?? 0;

$conn->close();
?>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kasir</title>
<style>
    
    body { font-family: Arial, sans-serif; margin: 0; padding: 0; background-color: #f4f4f4; }
    .container { display: flex; height: 100vh; }
    .sidebar { background-color: #5912e6; color: white; width: 250px; padding: 20px; display: flex; flex-direction: column; align-items: center; }
    .sidebar h1 { margin-bottom: 30px; }
    .sidebar button { margin-top: auto; background-color: #230d7b; border: none; padding: 10px; border-radius: 5px; cursor: pointer; color: white; font-size: 16px; }
    .content { width: 100%; padding: 20px; }
    .form-container { display: flex; justify-content: space-between; }
    .form-container div { width: 45%; }
    label, input, select { display: block; margin-bottom: 10px; width: 100%; }
    input, select { padding: 5px; font-size: 16px; }
    .btn-container { margin-top: 10px; }
    button { padding: 10px 15px; font-size: 16px; margin-right: 10px; cursor: pointer; }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    table, th, td { border: 1px solid black; }
    th, td { padding: 10px; text-align: center; }
    .total-container { margin-top: 20px; text-align: right; }
</style>
</head>
<body>
<div class="container">
    <div class="sidebar">
        <h1>KASIR</h1>
        <h2>KELOLA TRANSAKSI</h2>
        <button onclick="location.reload()">Logout</button>
    </div>
    <div class="content">
        <h2>Form Transaksi</h2>
        <form method="post">
            <div class="form-container">
                <div>
                    <label for="menu">Pilih Kode Barang</label>
                    <select id="menu" name="kode">
                        <option value="">-- Pilih --</option>
                        <option value="fan01" data-name="Fanta Strawberry" data-price="10000" <?= (isset($edit_data) && $edit_data['kode'] == 'fan01') ? 'selected' : '' ?>>fan01</option>
                        <option value="fan02" data-name="Fanta Mangga" data-price="10000" <?= (isset($edit_data) && $edit_data['kode'] == 'fan02') ? 'selected' : '' ?>>fan02</option>
                    </select>

                    <label for="nama">Nama Barang</label>
                    <input type="text" id="nama" name="nama" value="<?= isset($edit_data) ? $edit_data['nama'] : '' ?>">

                    <label for="price">Harga Satuan</label>
                    <input type="text" id="price" name="harga" value="<?= isset($edit_data) ? 'Rp. '.number_format($edit_data['harga'],0,',','.') : '' ?>">

                    <label for="quantity">Kuantitas</label>
                    <input type="number" id="quantity" name="quantity" value="<?= isset($edit_data) ? 1 : '' ?>">
                </div>

                <div>
                    <label for="total-price">Subtotal</label>
                    <input type="text" id="total-price" name="subtotal" readonly>

                    <input type="hidden" name="id" value="<?= isset($edit_data) ? $edit_data['id'] : '' ?>">

                    <div class="btn-container">
                        <button type="submit"><?= isset($edit_data) ? 'Update' : 'Tambah' ?></button>
                        <button type="button" onclick="resetForm()">Reset</button>
                    </div>
                </div>
            </div>
        </form>

        <table id="cart">
            <thead>
                <tr>
                    <th>ID Transaksi</th>
                    <th>Kode Barang</th>
                    <th>Nama Barang</th>
                    <th>Harga Satuan</th>
                    <th>Subtotal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php
            if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_object()) {
            ?>
                <tr>
                    <td><?= $row->id ?></td>
                    <td><?= $row->kode ?></td>
                    <td><?= $row->nama ?></td>
                    <td><?= $row->harga ?></td>
                    <td><?= $row->subtotal ?></td>
                    <td>
                        <a href="?id=<?= $row->id ?>&aksi=edit" onclick="return confirm('Yakin ingin edit?')">
                            <button type="button">Edit</button>
                        </a>
                        <a href="?id=<?= $row->id ?>&aksi=hapus" onclick="return confirm('Yakin ingin hapus?')">
                            <button type="button">Hapus</button>
                        </a>
                    </td>
                </tr>
            <?php
                }
            } else {
                echo "<tr><td colspan='6'>Tidak ada data</td></tr>";
            }
            ?>
            </tbody>
        </table>

        <div class="total-container">
            <h3>Total Harga: Rp. <?= number_format($grand_total, 0, ',', '.') ?></h3>
        </div>

        <div class="btn-container">
            <button>Bayar</button>
            <button>Print</button>
            <button>Simpan</button>
        </div>
    </div>
</div>

<script>
    const menu = document.getElementById("menu");
    const nama = document.getElementById("nama");
    const price = document.getElementById("price");
    const qty = document.getElementById("quantity");
    const total = document.getElementById("total-price");

    menu.addEventListener("change", () => {
        const selected = menu.options[menu.selectedIndex];
        const harga = parseInt(selected.dataset.price || 0);
        const namaBarang = selected.dataset.name || '';
        price.value = `Rp. ${harga.toLocaleString("id-ID")}`;
        nama.value = namaBarang;
        updateTotal();
    });

    qty.addEventListener("input", updateTotal);

    function updateTotal() {
        const selected = menu.options[menu.selectedIndex];
        const harga = parseInt(selected.dataset.price || 0);
        const jumlah = parseInt(qty.value || 0);
        const totalHarga = harga * jumlah;
        total.value = `Rp. ${totalHarga.toLocaleString("id-ID")}`;
    }

    function resetForm() {
        menu.selectedIndex = 0;
        nama.value = "";
        price.value = "";
        qty.value = "";
        total.value = "";
    }
</script>
</body>
</html>
