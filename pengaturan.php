<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['nama'])) {
    header("Location: login.php");
    exit;
}

$user_nama = $_SESSION['nama'];

// --- PROSES UPDATE ---
if (isset($_POST['update'])) {
    $nama_baru = mysqli_real_escape_string($conn, $_POST['nama_baru']);
    $tema_baru = $_POST['tema'];
    $bahasa_baru = $_POST['bahasa'];
    
    // Update Password jika diisi
    if (!empty($_POST['password_baru'])) {
        $pw = $_POST['password_baru'];
        mysqli_query($conn, "UPDATE users SET password = '$pw' WHERE nama = '$user_nama'");
    }

    // Simpan Foto Profil (Crop)
    if (!empty($_POST['cropped_image'])) {
        $data = $_POST['cropped_image'];
        list($type, $data) = explode(';', $data);
        list(, $data)      = explode(',', $data);
        $data = base64_decode($data);
        if (!is_dir('uploads')) { mkdir('uploads', 0777, true); }
        $foto_nama = time() . "_" . uniqid() . ".jpg";
        file_put_contents("uploads/" . $foto_nama, $data);
        mysqli_query($conn, "UPDATE users SET foto = '$foto_nama' WHERE nama = '$user_nama'");
    }

    // Update Nama, Tema, dan Bahasa
    mysqli_query($conn, "UPDATE users SET nama = '$nama_baru', tema = '$tema_baru', bahasa = '$bahasa_baru' WHERE nama = '$user_nama'");
    
    // Update session supaya nama di navbar/halaman lain ikut berubah
    $_SESSION['nama'] = $nama_baru;
    
    // Redirect supaya tidak resubmit form saat refresh
    header("Location: pengaturan.php?status=sukses");
    exit;
}

// --- AMBIL DATA TERBARU UNTUK TAMPILAN ---
$query = mysqli_query($conn, "SELECT * FROM users WHERE nama = '$user_nama'");
$user = mysqli_fetch_array($query);

// 1. LOGIKA BAHASA
$lang = $user['bahasa']; 
$text = [
    'id' => [
        'judul' => 'Setelan Akun',
        'sub' => 'Kelola info, privasi, dan keamanan Anda',
        'info' => 'Info Pribadi',
        'nama' => 'Nama Lengkap',
        'sandi' => 'Kata Sandi',
        'pref' => 'Preferensi Web',
        'bahasa' => 'Bahasa',
        'tema' => 'Tema Tampilan',
        'simpan' => 'Simpan Perubahan',
        'keluar' => 'Keluar'
    ],
    'en' => [
        'judul' => 'Account Settings',
        'sub' => 'Manage your info, privacy, and security',
        'info' => 'Personal Info',
        'nama' => 'Full Name',
        'sandi' => 'Password',
        'pref' => 'Web Preferences',
        'bahasa' => 'Language',
        'tema' => 'Display Theme',
        'simpan' => 'Save Changes',
        'keluar' => 'Sign Out'
    ]
];
$t = (isset($text[$lang])) ? $text[$lang] : $text['id'];

// 2. LOGIKA TEMA (CSS Variable)
// Kita gunakan strtolower untuk memastikan pengecekan tidak error
$is_dark = (strtolower($user['tema']) == 'dark');

$bg_color     = $is_dark ? '#202124' : '#f8f9fa';
$card_bg      = $is_dark ? '#2d2e31' : '#ffffff';
$text_color   = $is_dark ? '#e8eaed' : '#202124';
$border_color = $is_dark ? '#3c4043' : '#dadce0';
$input_bg     = $is_dark ? '#3c4043' : '#ffffff';
?>

<!DOCTYPE html>
<html lang="<?= $lang ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $t['judul'] ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { 
            --blue: #1a73e8; 
            --bg: <?= $bg_color ?>; 
            --card: <?= $card_bg ?>; 
            --text: <?= $text_color ?>; 
            --border: <?= $border_color ?>;
            --input-bg: <?= $input_bg ?>;
        }

        body { 
            margin: 0; 
            font-family: 'Roboto', Arial, sans-serif; 
            background-color: var(--bg); 
            color: var(--text); 
            transition: background 0.3s, color 0.3s; 
        }

        .header { 
            background-color: var(--card); 
            padding: 15px 25px; 
            border-bottom: 1px solid var(--border); 
            display: flex; 
            align-items: center; 
            gap: 20px; 
        }

        .container { max-width: 700px; margin: 30px auto; padding: 0 15px; }

        .card { 
            background-color: var(--card); 
            border: 1px solid var(--border); 
            border-radius: 8px; 
            margin-bottom: 20px; 
            padding: 25px; 
            text-align: left; 
        }

        .setting-row { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            padding: 18px 0; 
            border-bottom: 1px solid var(--border); 
        }
        .setting-row:last-child { border-bottom: none; }

        input[type="text"], input[type="password"], select { 
            background-color: var(--input-bg); 
            color: var(--text); 
            border: 1px solid var(--border); 
            padding: 10px; 
            border-radius: 6px; 
            font-size: 0.9rem;
        }

        .btn-main { 
            background-color: var(--blue); 
            color: white; 
            border: none; 
            padding: 12px 28px; 
            border-radius: 6px; 
            cursor: pointer; 
            float: right; 
            margin-top: 10px; 
            font-weight: bold; 
            transition: 0.2s;
        }
        .btn-main:hover { background-color: #1557b0; }

        .profile-img { 
            width: 90px; 
            height: 90px; 
            border-radius: 50%; 
            object-fit: cover; 
            border: 3px solid var(--blue); 
            margin-bottom: 10px;
        }

        #notif { 
            position: fixed; 
            bottom: 30px; 
            left: 50%; 
            transform: translateX(-50%); 
            background-color: #323232; 
            color: white; 
            padding: 12px 25px; 
            border-radius: 8px; 
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
            z-index: 1000;
        }

        /* Styling Input File */
        input[type="file"] { font-size: 0.8rem; color: var(--text); }
    </style>
</head>
<body>

<div class="header">
    <a href="index.php" style="color: var(--blue); font-size: 1.2rem;"><i class="fas fa-arrow-left"></i></a>
    <div>
        <div style="font-weight: 500; font-size: 1.2rem;"><?= $t['judul'] ?></div>
        <div style="font-size: 0.85rem; color: #80868b;"><?= $t['sub'] ?></div>
    </div>
</div>

<div class="container">
    <form method="POST" id="formUpdate" enctype="multipart/form-data">
        <!-- SEKSI INFO PRIBADI -->
        <div class="card">
            <h3 style="margin-top:0; color: var(--blue);"><i class="fas fa-user-circle"></i> <?= $t['info'] ?></h3>
            
            <div style="text-align: center; margin-bottom: 25px;">
                <?php 
                    $path = (!empty($user['foto']) && file_exists("uploads/".$user['foto'])) ? "uploads/".$user['foto'] : "https://ui-avatars.com/api/?name=".urlencode($user['nama'])."&background=1a73e8&color=fff";
                ?>
                <img src="<?= $path ?>" class="profile-img"><br>
                <input type="file" id="inputFoto" accept="image/*">
                
                <div id="cropBox" style="display:none; margin-top:20px; border: 1px solid var(--border); border-radius: 8px; overflow: hidden;">
                    <img id="imagePreview" style="max-width:100%">
                </div>
                <input type="hidden" name="cropped_image" id="cropped_input">
            </div>

            <div class="setting-row">
                <span><?= $t['nama'] ?></span>
                <input type="text" name="nama_baru" value="<?= htmlspecialchars($user['nama']) ?>" required>
            </div>
            
            <div class="setting-row">
                <span><?= $t['sandi'] ?></span>
                <input type="password" name="password_baru" placeholder="••••••••">
            </div>
        </div>

        <!-- SEKSI PREFERENSI -->
        <div class="card">
            <h3 style="margin-top:0; color: var(--blue);"><i class="fas fa-cog"></i> <?= $t['pref'] ?></h3>
            
            <div class="setting-row">
                <span><?= $t['bahasa'] ?></span>
                <select name="bahasa">
                    <option value="id" <?= ($lang == 'id') ? 'selected' : '' ?>>Indonesia</option>
                    <option value="en" <?= ($lang == 'en') ? 'selected' : '' ?>>English</option>
                </select>
            </div>
            
            <div class="setting-row">
                <span><?= $t['tema'] ?></span>
                <select name="tema">
                    <option value="light" <?= (strtolower($user['tema']) == 'light') ? 'selected' : '' ?>>Light (Terang)</option>
                    <option value="dark" <?= (strtolower($user['tema']) == 'dark') ? 'selected' : '' ?>>Dark (Gelap)</option>
                </select>
            </div>
        </div>

        <button type="submit" name="update" class="btn-main"><?= $t['simpan'] ?></button>
    </form>
    
    <div style="margin-top: 100px; text-align: center;">
        <a href="logout.php" style="color: #d93025; text-decoration: none; font-weight: 500;">
            <i class="fas fa-sign-out-alt"></i> <?= $t['keluar'] ?>
        </a>
    </div>
</div>

<?php if(isset($_GET['status']) && $_GET['status'] == 'sukses'): ?>
    <div id="notif">✓ <?= ($lang == 'en') ? 'Changes saved' : 'Perubahan disimpan' ?></div>
    <script>
        setTimeout(() => { 
            const n = document.getElementById('notif');
            if(n) n.style.display='none'; 
        }, 3000);
    </script>
<?php endif; ?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>
<script>
    let cropper;
    const inputFoto = document.getElementById('inputFoto');
    const imagePreview = document.getElementById('imagePreview');
    const cropBox = document.getElementById('cropBox');

    inputFoto.addEventListener('change', function(e) {
        const reader = new FileReader();
        reader.onload = function(event) {
            cropBox.style.display = 'block';
            imagePreview.src = event.target.result;
            if (cropper) cropper.destroy();
            cropper = new Cropper(imagePreview, { 
                aspectRatio: 1, 
                viewMode: 1,
                background: false
            });
        };
        reader.readAsDataURL(e.target.files[0]);
    });

    document.getElementById('formUpdate').addEventListener('submit', function(e) {
        if (cropper) {
            const canvas = cropper.getCroppedCanvas({ width: 400, height: 400 });
            document.getElementById('cropped_input').value = canvas.toDataURL('image/jpeg');
        }
    });
</script>
</body>
</html>