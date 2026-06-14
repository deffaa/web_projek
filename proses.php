<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $nik = $_POST['nik'];
    $nama = $_POST['nama'];
    $tanda_tangan = $_POST['tanda_tangan'];

    if (empty($id)) {
        //TAMBAH DATA BARU
        $stmt = $conn->prepare("INSERT INTO warga (nik, nama_lengkap, tanda_tangan) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $nik, $nama, $tanda_tangan);
        $stmt->execute();
        $warga_id = $stmt->insert_id;
        $stmt->close();

        // Proses Multiple Files Upload jika ada file yang dipilih
        if (!empty($_FILES['files']['name'][0])) {
            if (!is_dir('uploads')) {
                mkdir('uploads', 0777, true);
            }
            
            foreach ($_FILES['files']['name'] as $key => $val) {
                $file_name = $_FILES['files']['name'][$key];
                $target_path = "uploads/" . time() . "_" . $file_name;
                
                if (move_uploaded_file($_FILES['files']['tmp_name'][$key], $target_path)) {
                    $stmt_file = $conn->prepare("INSERT INTO warga_files (warga_id, file_name, file_path) VALUES (?, ?, ?)");
                    $stmt_file->bind_param("iss", $warga_id, $file_name, $target_path);
                    $stmt_file->execute();
                    $stmt_file->close();
                }
            }
        }
    } else {
        //EDIT DATA
        if (!empty($tanda_tangan)) {
            // Edit beserta tanda tangan baru
            $stmt = $conn->prepare("UPDATE warga SET nik = ?, nama_lengkap = ?, tanda_tangan = ? WHERE id = ?");
            $stmt->bind_param("sssi", $nik, $nama, $tanda_tangan, $id);
        } else {
            // Edit tanpa mengubah tanda tangan yang lama
            $stmt = $conn->prepare("UPDATE warga SET nik = ?, nama_lengkap = ? WHERE id = ?");
            $stmt->bind_param("ssi", $nik, $nama, $id);
        }
        $stmt->execute();
        $stmt->close();
    }

    header("Location: index.php?status=success");
    exit();
}

//HAPUS DATA
if (isset($_GET['action']) && $_GET['action'] == 'delete') {
    $id = $_GET['id'];
    
    // Hapus file fisik dari server terlebih dahulu
    $res = $conn->query("SELECT file_path FROM warga_files WHERE warga_id = $id");
    while($row = $res->fetch_assoc()) {
        if(file_exists($row['file_path'])) unlink($row['file_path']);
    }

    // Hapus record dari database (Tabel warga_files ikut terhapus)
    $conn->query("DELETE FROM warga WHERE id = $id");

    header("Location: index.php?status=deleted");
    exit();
}
?>