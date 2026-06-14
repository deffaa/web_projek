//SYSTEM AUTENTIKASI LOGIN & LOGOUT
const loginForm = document.getElementById('login-form');

if (loginForm) {
    loginForm.addEventListener('submit', (e) => {
        e.preventDefault();
        
        const usernameInput = loginForm.querySelector('input[type="text"]').value;
        const passwordInput = loginForm.querySelector('input[type="password"]').value;

        // Kirim data login ke server login.php via AJAX fetch
        fetch('login.php', {
            method: 'POST',
            headers: { 
                'Content-Type': 'application/json' 
            },
            body: JSON.stringify({ username: usernameInput, password: passwordInput })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Jika login sukses, refresh halaman agar PHP membaca session baru
                window.location.reload();
            } else {
                // MEMBERIKAN PERINGATAN JIKA USERNAME/PASSWORD SALAH ATAU KOSONG
                alert("⚠️ Gagal Masuk: " + data.message);
            }
        })
        .catch(err => {
            console.error("Error login:", err);
            alert("❌ Terjadi kesalahan koneksi sistem login.");
        });
    });
}

// Event handler untuk tombol logout
const logoutBtn = document.getElementById('logout-btn');
if (logoutBtn) {
    logoutBtn.addEventListener('click', () => {
        if (confirm("Apakah Anda yakin ingin logout dari sistem?")) {
            // Alihkan halaman secara langsung ke file logout.php
            window.location.href = 'logout.php';
        }
    });
}

// KONTROL MODAL & CANVAS DIGITAL SIGNATURE (PROTEKSI AMAN)
const modal = document.getElementById('modal-overlay');
const openModalBtn = document.getElementById('open-modal-btn');
const closeModalBtn = document.getElementById('close-modal');
const canvas = document.getElementById('signature-pad');
let ctx = null;
let drawing = false;
let isCanvasBlank = true;

if (canvas) {
    ctx = canvas.getContext('2d');
    
    // Logika menggambar di dalam Canvas Pad Tanda Tangan
    canvas.addEventListener('mousedown', () => drawing = true);
    canvas.addEventListener('mouseup', () => { drawing = false; ctx.beginPath(); });
    canvas.addEventListener('mousemove', (e) => {
        if (!drawing) return;
        const rect = canvas.getBoundingClientRect();
        ctx.lineWidth = 2.5;
        ctx.lineCap = 'round';
        ctx.strokeStyle = '#0f172a';
        ctx.lineTo(e.clientX - rect.left, e.clientY - rect.top);
        ctx.stroke();
        isCanvasBlank = false;
    });
}

// Membuka modal untuk TAMBAH DATA BARU
if (openModalBtn) {
    openModalBtn.onclick = () => {
        document.getElementById('edit-id').value = ""; 
        document.getElementById('modal-title').innerText = "Formulir Entri Data";
        document.getElementById('crud-form').reset();
        if (ctx) ctx.clearRect(0, 0, canvas.width, canvas.height);
        isCanvasBlank = true;
        modal.classList.remove('modal-hidden');
    };
}

// Menutup modal via tombol Batal
if (closeModalBtn) {
    closeModalBtn.onclick = () => {
        modal.classList.add('modal-hidden');
    };
}

// Tombol untuk membersihkan coretan canvas
const clearCanvasBtn = document.getElementById('clear-canvas');
if (clearCanvasBtn && ctx) {
    clearCanvasBtn.onclick = () => {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        isCanvasBlank = true;
    };
}

// Konversi gambar canvas menjadi string Base64 Data URL sebelum form dikirim
const crudForm = document.getElementById('crud-form');
if (crudForm) {
    crudForm.onsubmit = function() {
        if (!isCanvasBlank && canvas) {
            document.getElementById('signature-data').value = canvas.toDataURL();
        }
    };
}


// =========================================================================
// 3. AKSI ACTION CRUD DATABASE (EDIT & HAPUS BERBASIS DATABASE)
// =========================================================================
function editRow(btn, id, nik, nama) {
    if(!modal) return;
    document.getElementById('edit-id').value = id;
    document.getElementById('input-nik').value = nik;
    document.getElementById('input-nama').value = nama;
    document.getElementById('modal-title').innerText = "Edit Data Terpilih (#" + id + ")";
    
    if (ctx) ctx.clearRect(0, 0, canvas.width, canvas.height); 
    isCanvasBlank = true; 
    
    modal.classList.remove('modal-hidden');
}

function deleteRow(id) {
    if (confirm("Apakah Anda yakin ingin menghapus data warga ini secara permanen dari database?")) {
        window.location.href = "proses.php?action=delete&id=" + id;
    }
}


// =========================================================================
// 4. FITUR LIVE SEARCH DATA TABLE
// =========================================================================
const searchInput = document.getElementById('search-input');
if (searchInput) {
    searchInput.addEventListener('input', function() {
        const filter = this.value.toLowerCase();
        const rows = document.getElementById('table-body').getElementsByTagName('tr');
        
        for (let row of rows) {
            if (row.cells.length < 3) continue;
            
            const nikText = row.cells[1].innerText.toLowerCase();
            const namaText = row.cells[2].innerText.toLowerCase();
            
            if (nikText.includes(filter) || namaText.includes(filter)) {
                row.style.display = "";
            } else {
                row.style.display = "none";
            }
        }
    });
}


// =========================================================================
// 5. FITUR EXPORT DATA (EXCEL, PDF, PRINT)
// =========================================================================
function exportExcel() {
    let table = document.getElementById("data-table");
    if(!table) return;
    let clonedTable = table.cloneNode(true);
    for (let row of clonedTable.rows) { 
        row.deleteCell(-1); 
    }
    const url = 'data:application/vnd.ms-excel,' + encodeURIComponent(clonedTable.outerHTML);
    const link = document.createElement("a");
    link.href = url;
    link.download = "Laporan_Data_Warga.xls";
    link.click();
}

function exportPDF() { window.print(); }
function printData() { window.print(); }