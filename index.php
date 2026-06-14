<?php
//Wajib aktifkan session di baris paling pertama
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'koneksi.php';

// Cek apakah admin sudah berhasil login atau belum
$is_logged_in = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;

//Ambil data statistik dari database (Hanya jika sudah login)
$total_warga = 0;
$total_files = 0;
$total_ttd = 0;

if ($is_logged_in) {
    $q_warga = $conn->query("SELECT COUNT(*) as total FROM warga");
    if($q_warga) $total_warga = $q_warga->fetch_assoc()['total'];

    $q_files = $conn->query("SELECT COUNT(*) as total FROM warga_files");
    if($q_files) $total_files = $q_files->fetch_assoc()['total'];

    $q_ttd = $conn->query("SELECT COUNT(*) as total FROM warga WHERE tanda_tangan != '' AND tanda_tangan NOT LIKE '%sampleString%'");
    if($q_ttd) $total_ttd = $q_ttd->fetch_assoc()['total'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Data Warga</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* CSS Tambahan Langsung untuk Menjamin Form Login Muncul di Atas Blank Hitam */
        .auth-wrapper {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background-color: #0f172a !important; /*Latar belakang gelap*/
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 999999 !important;
        }
        .auth-box {
            background: #ffffff !important;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
            width: 100%;
            max-width: 400px;
            color: #333333 !important;
            z-index: 1000000 !important;
            position: relative;
        }
        .auth-box h2 { margin-bottom: 8px; color: #1e293b; }
        .auth-box p { margin-bottom: 20px; color: #64748b; font-size: 14px; }
        .auth-box input {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 14px;
        }
        .auth-box button {
            width: 100%;
            padding: 12px;
            background-color: #2563eb;
            color: white;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
        }
        .auth-box button:hover { background-color: #1d4ed8; }
    </style>
</head>
<body>

    <?php if (!$is_logged_in): ?>
    <div id="login-container" class="auth-wrapper">
        <div class="auth-box">
            <h2>Welcome Back</h2>
            <p>Silakan login untuk mengakses dashboard</p>
            <form id="login-form">
                <input type="text" placeholder="Username" required autocomplete="off">
                <input type="password" placeholder="Password" required autocomplete="off">
                <button type="submit">Login</button>
            </form>
        </div>
    </div>
    <?php endif; ?>


    <?php if ($is_logged_in): ?>
    <div id="dashboard-container">
        <nav class="navbar">
            <h1>Data Warga Setempat</h1>
            <div style="display: flex; align-items: center; gap: 15px;">
                <span style="color: #94a3b8; font-size: 14px;">Halo, <strong><?= htmlspecialchars($_SESSION['username']); ?></strong></span>
                <button id="logout-btn" class="btn-logout">Logout</button>
            </div>
        </nav>

        <main class="content">
            
            <div class="stats-grid no-print">
                <div class="stat-card">
                    <div class="stat-icon icon-blue">👥</div>
                    <div class="stat-details">
                        <span>Total Warga Terdata</span>
                        <h3 id="stat-total-warga"><?= $total_warga; ?> Orang</h3>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon icon-green">📁</div>
                    <div class="stat-details">
                        <span>Total Dokumen</span>
                        <h3 id="stat-total-dokumen"><?= $total_files; ?> File</h3>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon icon-amber">✒️</div>
                    <div class="stat-details">
                        <span>Kelengkapan TTD</span>
                        <h3 id="stat-total-ttd"><?= $total_ttd; ?> Terisi</h3>
                    </div>
                </div>
            </div>

            <div class="header-actions">
                <h2>Master Data Table</h2>
                
                <div class="search-box">
                    <input type="text" id="search-input" placeholder="Cari Nama atau NIK...">
                </div>

                <div class="buttons">
                    <button id="open-modal-btn" class="btn-success">+ Tambah Data</button>
                    <button onclick="exportExcel()" class="btn-excel">Excel</button>
                    <button onclick="exportPDF()" class="btn-pdf">PDF</button>
                    <button onclick="printData()" class="btn-print">Print</button>
                </div>
            </div>

            <div class="table-responsive">
                <table id="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>NIK</th> 
                            <th>Nama Lengkap</th>
                            <th>File Terupload</th>
                            <th>Tanda Tangan</th>
                            <th class="no-print" style="width: 140px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="table-body">
                        <?php
                        // Ambil data gabungan dari database MySQL
                        $sql = "SELECT w.*, (SELECT COUNT(*) FROM warga_files WHERE warga_id = w.id) as jml_file,
                                       (SELECT file_name FROM warga_files WHERE warga_id = w.id LIMIT 1) as file_pertama 
                                FROM warga w ORDER BY w.id DESC";
                        $result = $conn->query($sql);

                        if ($result && $result->num_rows > 0) {
                            while($row = $result->fetch_assoc()) {
                                echo "<tr data-id='".$row['id']."'>";
                                echo "<td>#".$row['id']."</td>";
                                echo "<td><strong>".htmlspecialchars($row['nik'])."</strong></td>";
                                echo "<td>".htmlspecialchars($row['nama_lengkap'])."</td>";
                                
                                // Tampilan Badge Berkas File
                                echo "<td>";
                                if ($row['jml_file'] > 0) {
                                    $lbl = $row['jml_file'] > 1 ? substr($row['file_pertama'],0,10)."... (+".($row['jml_file']-1).")" : substr($row['file_pertama'],0,14);
                                    echo "<div class='file-badge' title='Ada ".$row['jml_file']." file'><span class='file-icon'>📄</span><span class='file-name-text'>".htmlspecialchars($lbl)."</span></div>";
                                } else {
                                    echo "<span class='no-file-text'>Tidak ada file</span>";
                                }
                                echo "</td>";
                                
                                // Tampilan Gambar Tanda Tangan
                                echo "<td><img src='".$row['tanda_tangan']."' class='signature-img-preview'></td>";
                                
                                // Tombol Aksi
                                echo "<td class='no-print'>
                                        <button class='btn-edit' onclick='editRow(this, ".$row['id'].", \"".$row['nik']."\", \"".$row['nama_lengkap']."\")'>Edit</button>
                                        <button class='btn-danger' onclick='deleteRow(".$row['id'].")'>Hapus</button>
                                      </td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='6' style='text-align:center; color:#94a3b8;'>Belum ada data di database.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <div id="modal-overlay" class="modal-hidden">
        <div class="modal-content">
            <h3 id="modal-title">Formulir Entri Data</h3>
            <hr>
            <form id="crud-form" action="proses.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" id="edit-id" name="id" value="">
                <input type="hidden" id="signature-data" name="tanda_tangan" value="">

                <div class="form-group">
                    <label for="input-nik">NIK (Nomor Induk Kependudukan):</label>
                    <input type="text" id="input-nik" name="nik" placeholder="Masukkan 16 digit NIK..." required pattern="[0-9]{16}">
                </div>

                <div class="form-group">
                    <label for="input-nama">Nama Lengkap:</label>
                    <input type="text" id="input-nama" name="nama" placeholder="Masukkan nama..." required>
                </div>

                <div class="form-group">
                    <label for="input-files">Upload Multiple Files:</label>
                    <input type="file" id="input-files" name="files[]" multiple>
                </div>

                <div class="form-group">
                    <label>Tanda Tangan Digital:</label>
                    <div class="canvas-container">
                        <canvas id="signature-pad" width="400" height="150"></canvas>
                        <button type="button" id="clear-canvas">Bersihkan Canvas</button>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" id="close-modal" class="btn-danger">Batal</button>
                    <button type="submit" class="btn-primary">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
    <?php endif; ?>

    <script src="script.js"></script>
</body>
</html>