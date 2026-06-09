<?php
// 1. KONEKSI DATABASE
$host = "sql100.infinityfree.com"; 
$user = "if0_41603459";           
$pass = "iNnySfax"; 
$db   = "if0_41603459_inventaris_lab";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die(json_encode(["status" => "error", "message" => "Koneksi database gagal."]));
}

header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

// Mengambil parameter 'action' dari URL atau Form Data
$action = $_REQUEST['action'] ?? '';

switch ($action) {

    // ==========================================
    // BAGIAN 1: DATA ALAT (Teman Kedua)
    // ==========================================
    case 'view_alat':
        $result = mysqli_query($koneksi, "SELECT * FROM alat");
        $data = array();
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
        echo json_encode(["status" => "success", "data" => $data]);
        break;

    case 'create_alat':
        $id_alat   = $_POST['id_alat'] ?? '';
        $nama_alat = $_POST['nama_alat'] ?? '';
        $asal_lab  = $_POST['asal_lab'] ?? ''; // Lab IoT / Lab Komputer
        $status    = $_POST['status'] ?? 'Tersedia';

        if (empty($id_alat) || empty($nama_alat) || empty($asal_lab)) {
            echo json_encode(["status" => "error", "message" => "Data alat belum lengkap."]);
            break;
        }
        $query = "INSERT INTO alat (id_alat, nama_alat, asal_lab, status) VALUES ('$id_alat', '$nama_alat', '$asal_lab', '$status')";
        if (mysqli_query($koneksi, $query)) {
            echo json_encode(["status" => "success", "message" => "Alat berhasil ditambahkan."]);
        } else {
            echo json_encode(["status" => "error", "message" => mysqli_error($koneksi)]);
        }
        break;

    case 'update_alat':
        $id_alat   = $_POST['id_alat'] ?? '';
        $nama_alat = $_POST['nama_alat'] ?? '';
        $asal_lab  = $_POST['asal_lab'] ?? '';
        $status    = $_POST['status'] ?? '';

        $query = "UPDATE alat SET nama_alat='$nama_alat', asal_lab='$asal_lab', status='$status' WHERE id_alat='$id_alat'";
        if (mysqli_query($koneksi, $query)) {
            echo json_encode(["status" => "success", "message" => "Data alat berhasil diperbarui."]);
        } else {
            echo json_encode(["status" => "error", "message" => mysqli_error($koneksi)]);
        }
        break;

    case 'delete_alat':
        $id_alat = $_POST['id_alat'] ?? '';
        $query = "DELETE FROM alat WHERE id_alat='$id_alat'";
        if (mysqli_query($koneksi, $query)) {
            echo json_encode(["status" => "success", "message" => "Alat berhasil dihapus."]);
        } else {
            echo json_encode(["status" => "error", "message" => mysqli_error($koneksi)]);
        }
        break;


    // ==========================================
    // BAGIAN 2: DATA PEMINJAM (Teman Pertama - Yunda)
    // ==========================================
    case 'view_peminjam':
        $result = mysqli_query($koneksi, "SELECT * FROM peminjam");
        $data = array();
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
        echo json_encode(["status" => "success", "data" => $data]);
        break;

    case 'create_peminjam':
        $id_peminjam   = $_POST['id_peminjam'] ?? '';
        $nama_peminjam = $_POST['nama_peminjam'] ?? '';
        $no_hp         = $_POST['no_hp'] ?? '';

        if (empty($id_peminjam) || empty($nama_peminjam)) {
            echo json_encode(["status" => "error", "message" => "NIM/Nama Pengguna wajib diisi."]);
            break;
        }
        $query = "INSERT INTO peminjam (id_peminjam, nama_peminjam, no_hp) VALUES ('$id_peminjam', '$nama_peminjam', '$no_hp')";
        if (mysqli_query($koneksi, $query)) {
            echo json_encode(["status" => "success", "message" => "Peminjam berhasil didaftarkan."]);
        } else {
            echo json_encode(["status" => "error", "message" => mysqli_error($koneksi)]);
        }
        break;

    case 'update_peminjam':
        $id_peminjam   = $_POST['id_peminjam'] ?? '';
        $nama_peminjam = $_POST['nama_peminjam'] ?? '';
        $no_hp         = $_POST['no_hp'] ?? '';

        $query = "UPDATE peminjam SET nama_peminjam='$nama_peminjam', no_hp='$no_hp' WHERE id_peminjam='$id_peminjam'";
        if (mysqli_query($koneksi, $query)) {
            echo json_encode(["status" => "success", "message" => "Data peminjam berhasil diubah."]);
        } else {
            echo json_encode(["status" => "error", "message" => mysqli_error($koneksi)]);
        }
        break;

    case 'delete_peminjam':
        $id_peminjam = $_POST['id_peminjam'] ?? '';
        $query = "DELETE FROM peminjam WHERE id_peminjam='$id_peminjam'";
        if (mysqli_query($koneksi, $query)) {
            echo json_encode(["status" => "success", "message" => "Peminjam berhasil dihapus."]);
        } else {
            echo json_encode(["status" => "error", "message" => mysqli_error($koneksi)]);
        }
        break;


    // ==========================================
    // BAGIAN 3: RIWAYAT PEMINJAMAN (Bagian Kamu)
    // ==========================================
    case 'view_riwayat':
        $query = "SELECT r.id_pinjam, r.id_alat, a.nama_alat, a.asal_lab,
                         r.id_peminjam, p.nama_peminjam, p.no_hp,
                         r.tanggal_pinjam, r.tanggal_kembali
                  FROM riwayat_peminjaman r
                  JOIN alat a ON r.id_alat = a.id_alat
                  JOIN peminjam p ON r.id_peminjam = p.id_peminjam";
        $result = mysqli_query($koneksi, $query);
        $data = array();
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
        echo json_encode(["status" => "success", "data" => $data]);
        break;

    case 'create_riwayat':
        $id_pinjam       = $_POST['id_pinjam'] ?? '';
        $id_alat         = $_POST['id_alat'] ?? '';
        $id_peminjam     = $_POST['id_peminjam'] ?? '';
        $tanggal_pinjam  = $_POST['tanggal_pinjam'] ?? '';
        $tanggal_kembali = $_POST['tanggal_kembali'] ?? '';

        if (empty($id_pinjam) || empty($id_alat) || empty($id_peminjam) || empty($tanggal_pinjam)) {
            echo json_encode(["status" => "error", "message" => "Data transaksi kurang lengkap."]);
            break;
        }

        // Validasi status alat sebelum meminjam
        $cek_alat = mysqli_query($koneksi, "SELECT status FROM alat WHERE id_alat = '$id_alat'");
        $data_alat = mysqli_fetch_assoc($cek_alat);

        if (!$data_alat) {
            echo json_encode(["status" => "error", "message" => "Alat tidak ditemukan."]);
            break;
        } elseif ($data_alat['status'] == 'Dipinjam') {
            echo json_encode(["status" => "error", "message" => "Alat sedang dipinjam."]);
            break;
        } else {
            $tgl_kembali_val = empty($tanggal_kembali) ? "NULL" : "'$tanggal_kembali'";
            $query_insert = "INSERT INTO riwayat_peminjaman VALUES ('$id_pinjam', '$id_alat', '$id_peminjam', '$tanggal_pinjam', $tgl_kembali_val)";
            
            if (mysqli_query($koneksi, $query_insert)) {
                mysqli_query($koneksi, "UPDATE alat SET status = 'Dipinjam' WHERE id_alat = '$id_alat'");
                echo json_encode(["status" => "success", "message" => "Peminjaman berhasil dicatat."]);
            } else {
                echo json_encode(["status" => "error", "message" => mysqli_error($koneksi)]);
            }
        }
        break;

    case 'update_riwayat':
        $id_pinjam       = $_POST['id_pinjam'] ?? '';
        $id_alat         = $_POST['id_alat'] ?? '';
        $id_peminjam     = $_POST['id_peminjam'] ?? '';
        $tanggal_pinjam  = $_POST['tanggal_pinjam'] ?? '';
        $tanggal_kembali = $_POST['tanggal_kembali'] ?? '';

        $query_lama = mysqli_query($koneksi, "SELECT id_alat FROM riwayat_peminjaman WHERE id_pinjam = '$id_pinjam'");
        $data_lama = mysqli_fetch_assoc($query_lama);

        $tgl_kembali_val = empty($tanggal_kembali) ? "NULL" : "'$tanggal_kembali'";
        $query_update = "UPDATE riwayat_peminjaman SET id_alat='$id_alat', id_peminjam='$id_peminjam', tanggal_pinjam='$tanggal_pinjam', tanggal_kembali=$tgl_kembali_val WHERE id_pinjam='$id_pinjam'";

        if (mysqli_query($koneksi, $query_update)) {
            if (!empty($tanggal_kembali)) {
                mysqli_query($koneksi, "UPDATE alat SET status = 'Tersedia' WHERE id_alat = '$id_alat'");
            } else if ($data_lama && $data_lama['id_alat'] != $id_alat) {
                mysqli_query($koneksi, "UPDATE alat SET status = 'Tersedia' WHERE id_alat = '" . $data_lama['id_alat'] . "'");
                mysqli_query($koneksi, "UPDATE alat SET status = 'Dipinjam' WHERE id_alat = '$id_alat'");
            }
            echo json_encode(["status" => "success", "message" => "Transaksi berhasil diperbarui."]);
        } else {
            echo json_encode(["status" => "error", "message" => mysqli_error($koneksi)]);
        }
        break;

    case 'delete_riwayat':
        $id_pinjam = $_POST['id_pinjam'] ?? '';
        $query_cari = mysqli_query($koneksi, "SELECT id_alat FROM riwayat_peminjaman WHERE id_pinjam = '$id_pinjam'");
        $data_transaksi = mysqli_fetch_assoc($query_cari);

        if ($data_transaksi) {
            $id_alat = $data_transaksi['id_alat'];
            if (mysqli_query($koneksi, "DELETE FROM riwayat_peminjaman WHERE id_pinjam = '$id_pinjam'")) {
                mysqli_query($koneksi, "UPDATE alat SET status = 'Tersedia' WHERE id_alat = '$id_alat'");
                echo json_encode(["status" => "success", "message" => "Transaksi berhasil dihapus."]);
            } else {
                echo json_encode(["status" => "error", "message" => mysqli_error($koneksi)]);
            }
        } else {
            echo json_encode(["status" => "error", "message" => "Data transaksi tidak ditemukan."]);
        }
        break;

    // Jika parameter action tidak sesuai atau kosong
    default:
        echo json_encode(["status" => "error", "message" => "Action tidak valid atau tidak ditemukan."]);
        break;
}

mysqli_close($koneksi);
?>