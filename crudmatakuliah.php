<?php 
session_start();

// Mencegah browser menyimpan cache
header("Cache-Control: no-cache, no-store, must-revalidate"); 
header("Pragma: no-cache"); 
header("Expires: 0"); 

if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}
require 'koneksidb.php';

// --- FUNGSI UPLOAD FILE (DIPERBARUI DENGAN VALIDASI KETAT) ---
function upload() {
    $namaFile = $_FILES['file_materi']['name'];
    $ukuranFile = $_FILES['file_materi']['size'];
    $error = $_FILES['file_materi']['error'];
    $tmpName = $_FILES['file_materi']['tmp_name'];

    // Cek apakah tidak ada file yang diupload
    if ($error === 4) {
        return null;
    }

    // 1. Validasi Ekstensi
    $ekstensiValid = ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'jpg', 'png', 'zip', 'rar'];
    $pecahNama = explode('.', $namaFile);
    $ekstensiFile = strtolower(end($pecahNama));

    if (!in_array($ekstensiFile, $ekstensiValid)) {
        $_SESSION['notifikasi'] = "Format file tidak valid! Hanya boleh dokumen dan gambar.";
        return false;
    }

    // 2. Validasi Ukuran (Max 5MB)
    if ($ukuranFile > 5000000) {
        $_SESSION['notifikasi'] = "Ukuran file terlalu besar! (Max 5MB)";
        return false;
    }

    // 3. SANITASI NAMA FILE (Fitur Baru)
    // Ambil nama file tanpa ekstensi
    $namaDasar = pathinfo($namaFile, PATHINFO_FILENAME);
    // Hapus karakter selain Huruf, Angka, dan Strip (-). Ganti spasi dengan strip.
    $namaBersih = preg_replace('/[^A-Za-z0-9-]/', '-', $namaDasar); 
    $namaBersih = preg_replace('/-+/', '-', $namaBersih); // Hapus strip berulang
    
    // Tambahkan Timestamp (waktu) agar nama file unik tapi tetap terbaca
    // Contoh hasil: 173356-Materi-Algoritma-Dasar.pdf
    $namaFileBaru = time() . '-' . $namaBersih . '.' . $ekstensiFile;

    move_uploaded_file($tmpName, 'uploads/' . $namaFileBaru);

    return $namaFileBaru;
}


// --- LOGIKA TAMBAH DATA ---
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama_mk'];
    $semester = $_POST['semester'];
    $sks = $_POST['sks'];
    $deskripsi = $_POST['deskripsi_mk'];
    
    // Upload file
    $file_materi = upload();
    if ($file_materi === false) {
        // Jika upload gagal (salah ekstensi/ukuran), redirect kembali
        header("Location: crudmatakuliah.php");
        exit;
    }

    // Jika user tidak upload file, set NULL atau string kosong
    if ($file_materi === null) {
        $file_materi = ""; 
    }

    $stmt = $conn->prepare("INSERT INTO tbl_matakuliah (nama_mk, semester, sks, deskripsi_mk, file_materi) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("siiss", $nama, $semester, $sks, $deskripsi, $file_materi);

    if ($stmt->execute()) {
        $_SESSION['notifikasi'] = "Matakuliah <b>$nama</b> (Sem $semester) berhasil ditambahkan!";
    } else {
        $_SESSION['notifikasi'] = "Gagal menambahkan: " . $stmt->error;
    }

    $stmt->close();
    header("Location: crudmatakuliah.php");
    exit();
}


// --- LOGIKA HAPUS DATA ---
if (isset($_GET['hapus'])) {
    $id_hapus = $_GET['hapus'];

    // Ambil nama file lama sebelum menghapus data
    $stmt_select = $conn->prepare("SELECT nama_mk, file_materi FROM tbl_matakuliah WHERE id = ?");
    $stmt_select->bind_param("i", $id_hapus);
    $stmt_select->execute();
    $result_select = $stmt_select->get_result();

    if ($result_select->num_rows > 0) {
        $row = $result_select->fetch_assoc();
        $nama_matakuliah = $row['nama_mk'];
        $file_lama = $row['file_materi'];
        
        // Hapus file fisik jika ada
        if (!empty($file_lama) && file_exists("uploads/" . $file_lama)) {
            unlink("uploads/" . $file_lama);
        }
    }
    $stmt_select->close();

    // Hapus record dari database
    $stmt_delete = $conn->prepare("DELETE FROM tbl_matakuliah WHERE id = ?");
    $stmt_delete->bind_param("i", $id_hapus);

    if ($stmt_delete->execute()) {
        $_SESSION['notifikasi'] = "Matakuliah <b>$nama_matakuliah</b> berhasil dihapus!";
    } else {
        $_SESSION['notifikasi'] = "Gagal menghapus: " . $stmt_delete->error;
    }

    $stmt_delete->close();
    header("Location: crudmatakuliah.php");
    exit();
    }

   // Ambil Data Edit
   $data_edit = null;
   if (isset($_GET['edit'])) {
      $id_edit = $_GET['edit'];
      $stmt = $conn->prepare("SELECT * FROM tbl_matakuliah WHERE id = ?");
      $stmt->bind_param("i", $id_edit);
      $stmt->execute();
      $result_edit = $stmt->get_result();
      $data_edit = $result_edit->fetch_assoc();
      $stmt->close();
   }


// --- LOGIKA UPDATE DATA ---
if (isset($_POST['simpan_edit'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama_mk'];
    $semester = $_POST['semester'];
    $sks = $_POST['sks'];
    $deskripsi = $_POST['deskripsi_mk'];
    $file_lama = $_POST['file_lama']; // File yang sudah ada di DB

    // Cek apakah user mengupload file baru
    if ($_FILES['file_materi']['error'] === 4) {
        // Jika tidak upload file baru, pakai file lama
        $file_materi = $file_lama;
    } else {
        // Jika upload file baru
        $file_materi = upload();
        if ($file_materi === false) {
             header("Location: crudmatakuliah.php");
             exit;
        }
        // Hapus file fisik yang lama agar server tidak penuh
        if (!empty($file_lama) && file_exists("uploads/" . $file_lama)) {
            unlink("uploads/" . $file_lama);
        }
    }

    $stmt = $conn->prepare("UPDATE tbl_matakuliah SET nama_mk = ?, semester = ?, sks = ?, deskripsi_mk = ?, file_materi = ? WHERE id = ?");
    $stmt->bind_param("siissi", $nama, $semester, $sks, $deskripsi, $file_materi, $id);

    if ($stmt->execute()) {
        $_SESSION['notifikasi'] = "Matakuliah dengan ID <b>$id</b> berhasil diubah!";
    } else {
        $_SESSION['notifikasi'] = "Gagal mengubah: " . $stmt->error;
    }

    $stmt->close();
    header("Location: crudmatakuliah.php");
    exit();
}


// --- LOGIKA READ DATA DENGAN FILTER & PENCARIAN (BARU) ---

// Ambil inputan dari URL (jika user melakukan pencarian/filter)
$filter_semester = isset($_GET['cari_semester']) ? $_GET['cari_semester'] : '';
$keyword_pencarian = isset($_GET['keyword']) ? $_GET['keyword'] : '';

// Query Dasar (WHERE 1=1 digunakan agar mudah menyambung AND)
$sql_read = "SELECT * FROM tbl_matakuliah WHERE 1=1";

// Jika user memilih semester tertentu
if (!empty($filter_semester)) {
    $sem = (int)$filter_semester; // Pastikan angka
    $sql_read .= " AND semester = $sem";
}

// Jika user mengetik kata kunci pencarian
if (!empty($keyword_pencarian)) {
    $key = $conn->real_escape_string($keyword_pencarian); // Amankan string
    $sql_read .= " AND (nama_mk LIKE '%$key%' OR deskripsi_mk LIKE '%$key%')";
}

// Urutkan data
$sql_read .= " ORDER BY semester ASC, nama_mk ASC";

// Inisialisasi variabel result sebagai false (kosong)
$result_read = false; 

// Cek apakah user sudah memilih semester
if (!empty($filter_semester)) {
    // Pastikan semester adalah angka untuk keamanan
    $sem = (int)$filter_semester; 

    // Mulai Query
    $sql_read = "SELECT * FROM tbl_matakuliah WHERE semester = $sem";

    // Jika ada pencarian kata kunci tambahan
    if (!empty($keyword_pencarian)) {
        $key = $conn->real_escape_string($keyword_pencarian);
        $sql_read .= " AND (nama_mk LIKE '%$key%' OR deskripsi_mk LIKE '%$key%')";
    }

    // Urutkan data berdasarkan nama
    $sql_read .= " ORDER BY nama_mk ASC";

    // Jalankan query
    $result_read = $conn->query($sql_read);
}

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>CRUD Matakuliah</title>
<style>
    /* CSS SAMA SEPERTI SEBELUMNYA, DITAMBAH DIKIT UNTUK LINK FILE */
    body { 
      font-family: 'Segoe UI', Arial, sans-serif; 
      margin: 0; padding: 20px; 
      padding-top: 100px; background: #E9F8F7; 
      color: #333; 
   }
    .navbar { 
      background-color: #66C7B4; 
      color: white; 
      padding: 15px 30px; 
      position: fixed; 
      top: 0; 
      left: 0; 
      width: 100%; 
      z-index: 1000; 
      display: flex; 
      justify-content: space-between; 
      align-items: center; 
      box-shadow: 0 2px 8px rgba(0,0,0,0.2); 
      border-bottom: 3px solid #4DAF9E; 
   }
    .navbar .brand {
      font-size: 22px; 
      font-weight: bold; 
      letter-spacing: 1px; 
   }
    .navbar .logout-link { 
      text-decoration: none; 
      background-color: #A44B4B; 
      color: white; 
      padding: 8px 16px; 
      border-radius: 6px; 
      font-weight: 600; 
      transition: 0.2s; 
      font-size: 14px; 
      margin-right: 35px; 
   }
    .navbar .logout-link:hover { 
      background-color: #8A3B3B; 
   }
    .container1, .container2 { 
      max-width: 900px; 
      margin: 20px auto;
      background: #FFFFFF; 
      padding: 25px; 
      border-radius: 14px; 
      box-shadow: 0 4px 12px rgba(0,0,0,0.1); 
      border-left: 6px solid #66C7B4; 
   }
    h1 { 
      text-align: center; 
      color: #2E6F67; 
      font-weight: 700; 
   }
    h2 { 
      background: #C5EBE6; 
      color: #2F6F66; 
      padding: 12px; 
      border-radius: 8px; 
      margin-bottom: 25px; 
      border-left: 6px solid #66C7B4;
   }
    .alert { 
      padding: 14px; 
      background-color: #B0E4DC; 
      color: #134D47; 
      margin-bottom: 18px; 
      border-radius: 10px; 
      font-weight: 600; 
      border-left: 6px solid #66C7B4; 
   }
    .form-group { 
      margin-bottom: 15px; 
   }
    label { 
      font-weight: 600; 
      color: #2E6F67; 
      display: block; 
      margin-bottom: 5px;
   }
    input[type="text"], input[type="number"], textarea, input[type="file"] { 
      width: 100%; 
      padding: 10px; 
      border: 1px solid #A7D6D0; 
      border-radius: 8px; 
      background: #F4FAFA; 
      outline: none; 
      transition: .2s; 
      color: #333; 
      box-sizing: border-box;
   }
    input:focus, textarea:focus { 
      border-color: #66C7B4; 
      box-shadow: 0 0 4px rgba(102,199,180,0.6); 
   }
    textarea { 
      min-height: 80px; 
   }
    .btn { 
      padding: 9px 16px; 
      cursor: pointer; 
      border: none; 
      border-radius: 8px; 
      font-weight: bold; 
      transition: 0.2s; 
      text-decoration: none; 
      display: inline-block; 
      font-size: 14px; 
   }
    .btn-success { 
      background-color: #5ABDAC; 
      color: white; 
   }
    .btn-success:hover { 
      background-color: #4FA99A; 
   }
    .btn-warning { 
      background-color: #D7EFEA; 
      color: #2A6D61; 
      border: 1px solid #99D0C5; 
   }
    .btn-warning:hover { 
      background-color: #C7E6DF; 
   }
    .btn-danger { 
      background-color: #B94A4A; 
      color: white; 
   }
    .btn-danger:hover { 
      background-color: #A03D3D; 
   }
    table { 
      width: 100%; 
      border-collapse: collapse; 
      overflow: hidden; 
      margin-top: 20px; 
      background: white; 
      border-radius: 12px; 
      box-shadow: 0 3px 8px rgba(0,0,0,0.1); 
   }
    th, td { 
      padding: 12px; 
      border-bottom: 1px solid #DDEBEB; 
      vertical-align: middle; 
   }
    th { 
      background: #AEE6DD; 
      color: #235D57; 
      text-align: center; 
      font-weight: 700; 
   }
    tr:hover { 
      background: #F0FAF8; 
   }
    .footer { 
      bottom: 0; 
      left: 0; 
      width: 100%; 
      background-color: #66C7B4; 
      color: white; 
      text-align: center; 
      padding: 15px; 
      font-size: 14px; 
      font-weight: 600; 
      letter-spacing: 1px; 
      box-shadow: 0 -2px 8px rgba(0,0,0,0.15); 
      border-top: 3px solid #4DAF9E; 
   }
    
    /* Style untuk link download */
    .link-file {
        color: #2E6F67;
        text-decoration: none;
        font-weight: bold;
        background: #D7EFEA;
        padding: 5px 10px;
        border-radius: 5px;
        font-size: 12px;
    }
    .link-file:hover {
        background: #66C7B4;
        color: white;
    }
</style>
</head>

<body>
    <nav class="navbar">
        <div class="brand">Manajemen Tugas Kuliah</div>
        <div>
            <a href="logout.php" class="logout-link" onclick="return confirm('Apakah Anda yakin ingin logout?')">Logout</a>
        </div>
    </nav>

    <h1>Manajemen Tugas Matakuliah</h1>

    <div class="container1">
        <?php if (isset($_SESSION['notifikasi'])): ?>
            <div class="alert" id="notifAlert">
                <?= $_SESSION['notifikasi']; ?>
            </div>
            <?php unset($_SESSION['notifikasi']); ?>
        <?php endif; ?>

        <h2>
            <?= $data_edit ? "Edit Matakuliah (ID: " . $data_edit['id'] . ")" : "Tambah Matakuliah Baru"; ?>
        </h2>

        <form action="crudmatakuliah.php" method="POST" enctype="multipart/form-data">
            <?php if ($data_edit): ?>
                <input type="hidden" name="id" value="<?= $data_edit['id']; ?>">
                <input type="hidden" name="file_lama" value="<?= $data_edit['file_materi']; ?>">
            <?php endif; ?>

            <div class="form-group">
                <label for="nama_mk">Nama Matakuliah:</label>
                <input type="text" name="nama_mk" required value="<?= $data_edit ? htmlspecialchars($data_edit['nama_mk']) : ''; ?>">
            </div>

            <div class="form-group">
                <label for="semester">Semester:</label>
                <select name="semester" required style="width: 100%; padding: 10px; border: 1px solid #A7D6D0; border-radius: 8px; background: #F4FAFA;">
                    <option value="">-- Pilih Semester --</option>
                    <?php for($i=1; $i<=8; $i++): ?>
                        <option value="<?= $i; ?>" <?= ($data_edit && $data_edit['semester'] == $i) ? 'selected' : ''; ?>>
                            Semester <?= $i; ?>
                        </option>
                    <?php endfor; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="sks">SKS:</label>
                <input type="number" name="sks" required value="<?= $data_edit ? $data_edit['sks'] : ''; ?>">
            </div>

            <div class="form-group">
                <label for="deskripsi_mk">Deskripsi Tugas:</label>
                <textarea name="deskripsi_mk"><?= $data_edit ? htmlspecialchars($data_edit['deskripsi_mk']) : ''; ?></textarea>
            </div>

            <div class="form-group">
                <label for="file_materi">File Materi (PDF, Doc, JPG, Zip):</label>
                <?php if ($data_edit && !empty($data_edit['file_materi'])): ?>
                    <div style="margin-bottom: 8px; font-size: 13px; color: #555;">
                        File saat ini: <a href="uploads/<?= $data_edit['file_materi']; ?>" target="_blank"><?= $data_edit['file_materi']; ?></a>
                    </div>
                <?php endif; ?>
                
                <input type="file" name="file_materi">
                <?php if ($data_edit): ?>
                    <small style="color: #888;">*Biarkan kosong jika tidak ingin mengubah file.</small>
                <?php endif; ?>
            </div>

            <div>
                <?php if ($data_edit): ?>
                    <button type="submit" name="simpan_edit" class="btn btn-warning">Simpan Data</button>
                    <a href="crudmatakuliah.php" class="btn btn-success">Batal</a>
                <?php else: ?>
                    <button type="submit" name="tambah" class="btn btn-success">Tambah Matakuliah</button>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <div class="container2">
        <h2>Daftar Tugas Matakuliah</h2>

        <form action="" method="GET" style="margin-bottom: 20px; background: #f8f9fa; padding: 15px; border-radius: 8px; border: 1px solid #ddd; display: flex; gap: 10px; flex-wrap: wrap;">
            
            <div style="flex: 1; min-width: 150px;">
                <select name="cari_semester" onchange="this.form.submit()" style="width: 100%; padding: 10px; border-radius: 5px; border: 1px solid #ccc;">
                    <option value="">-- Semua Semester --</option>
                    <?php for($i=1; $i<=8; $i++): ?>
                        <option value="<?= $i; ?>" <?= (isset($_GET['cari_semester']) && $_GET['cari_semester'] == $i) ? 'selected' : ''; ?>>
                            Tampilkan Semester <?= $i; ?>
                        </option>
                    <?php endfor; ?>
                </select>
            </div>

            <div style="flex: 3; min-width: 200px;">
                <input type="text" name="keyword" placeholder="Cari nama matakuliah atau deskripsi..." value="<?= isset($_GET['keyword']) ? htmlspecialchars($_GET['keyword']) : ''; ?>" style="width: 100%; padding: 10px; border-radius: 5px; border: 1px solid #ccc;">
            </div>

            <div>
                <button type="submit" class="btn btn-success">Cari</button>
                <a href="crudmatakuliah.php" class="btn btn-danger" style="text-decoration: none; display:inline-block;">Reset</a>
            </div>
        </form>

        <?php if (empty($filter_semester)): ?>
            
            <div style="text-align: center; padding: 60px; background: #f0f4f4; border-radius: 10px; border: 2px dashed #66C7B4; color: #555;">
                <h3 style="margin-top: 0; color: #2E6F67;">📂 Data Tidak Ditampilkan</h3>
                <p>Silakan pilih <b>Semester</b> pada menu dropdown di atas untuk melihat daftar tugas.</p>
            </div>

        <?php else: ?>

            <table>
                <thead>
                    <tr>
                        <th style="width: 30px;">No.</th>
                        <th>Nama Matakuliah</th>
                        <th>SKS</th>
                        <th>Deskripsi</th>
                        <th>File</th> 
                        <th style="width: 150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result_read && $result_read->num_rows > 0): ?>
                        <?php $no = 1; ?>
                        <?php while ($row = $result_read->fetch_assoc()): ?>
                            <tr>
                                <td style="text-align: center;"><?= $no++; ?></td>
                                <td><?= htmlspecialchars($row['nama_mk']); ?></td>
                                <td style="text-align: center;"><?= number_format($row['sks']); ?></td>
                                <td><?= htmlspecialchars($row['deskripsi_mk']); ?></td>
                                
                                <td style="text-align: center;">
                                    <?php if (!empty($row['file_materi'])): ?>
                                        <a href="uploads/<?= $row['file_materi']; ?>" class="link-file" target="_blank" download>
                                            Download
                                        </a>
                                    <?php else: ?>
                                        <span style="color: #aaa; font-style: italic; font-size: 12px;">Tidak ada</span>
                                    <?php endif; ?>
                                </td>

                                <td style="text-align: center;">
                                    <a href="crudmatakuliah.php?edit=<?= $row['id']; ?>" class="btn btn-warning">Edit</a>
                                    <a href="crudmatakuliah.php?hapus=<?= $row['id']; ?>" class="btn btn-danger" onclick="return confirm('Anda yakin ingin menghapus data ini?')">Hapus</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 30px; color: #888;">
                                <b>Tidak ada data tugas ditemukan untuk Semester <?= $filter_semester; ?>.</b>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>

        <?php endif; ?>
    </div>

    <footer class="footer">
    © 2025 Dibuat dengan ❤️ oleh Muhammad Arif Amrullah - D1A240040 Kelas 3 Reguler B
    </footer>

    <script>
        const alertElement = document.getElementById('notifAlert');
        if (alertElement) {
            setTimeout(() => {
                alertElement.style.opacity = '0';
                setTimeout(() => { alertElement.remove(); }, 500);
            }, 4000);
        }
        window.onunload = function() {};
        window.onpageshow = function(event) {
            if (event.persisted) {
                document.body.style.display = "none";
                window.location.reload();
            }
        };
    </script>

</body>
</html>