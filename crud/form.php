<?php
require_once __DIR__ . "/../controller/buku.php";

$bukuObj = new Buku();
$id = $_GET['id'] ?? null;
$isEdit = !empty($id);
$buku = null;

if ($isEdit) {
    $result = $bukuObj->getBookById($id);
    $buku = $result[0] ?? null;
    if (!$buku) {
        echo "<script>alert('Data buku tidak ditemukan'); window.location.href='../index.php';</script>";
        exit;
    }
}
?>

<!DOCTYPE html>
<head>
    <title><?= $isEdit ? 'Edit Buku' : 'Tambah Buku' ?> - Data Buku Bacaku</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            color: #333;
            margin: 0;
            padding: 40px 20px;
        }

        .container {
            max-width: 650px;
            margin: auto;
            background-color: white;
            padding: 30px;
            border: 1px solid #e5e5e5;
            border-radius: 8px;
        }

        h1 {
            margin-top: 0;
            font-size: 26px;
        }

        .subtitle {
            color: #777;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 11px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-family: Arial, sans-serif;
            font-size: 14px;
        }

        input:focus {
            outline: none;
            border-color: #888;
        }

        .button-group {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        button,
        .kembali {
            padding: 10px 16px;
            border: none;
            border-radius: 5px;
            font-size: 14px;
            cursor: pointer;
            text-decoration: none;
        }

        .simpan {
            background-color: #333;
            color: white;
        }

        .simpan:hover {
            background-color: #555;
        }

        .kembali {
            background-color: #eee;
            color: #333;
        }

        .kembali:hover {
            background-color: #ddd;
        }

        .cover-preview {
            width: 130px;
            margin-bottom: 10px;
            border-radius: 5px;
        }
    </style>
</head>

<body>

    <div class="container">

        <h1><?= $isEdit ? 'Edit Buku' : 'Tambah Buku' ?></h1>

        <p class="subtitle">
            <?= $isEdit
                ? 'Perbarui jumlah stok, edisi buku, cover, atau informasi buku yang sudah tersedia di perpustakaan.'
                : 'Masukkan informasi buku baru beserta cover buku untuk menambahkan koleksi ke perpustakaan.' ?>
        </p>

        <form method="post" enctype="multipart/form-data">

            <div class="form-group">
                <label for="judul">Judul Buku</label>
                <input type="text" id="judul" name="judul"
                    placeholder="Masukkan judul buku"
                    value="<?= htmlspecialchars($buku['judul'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label for="penulis">Penulis</label>
                <input type="text" id="penulis" name="penulis"
                    placeholder="Masukkan nama penulis"
                    value="<?= htmlspecialchars($buku['penulis'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label for="penerbit">Penerbit</label>
                <input type="text" id="penerbit" name="penerbit"
                    placeholder="Masukkan nama penerbit"
                    value="<?= htmlspecialchars($buku['penerbit'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label for="edisi">Edisi Buku</label>
                <input type="text" id="edisi" name="edisi"
                    placeholder="Contoh: Edisi 1 / Edisi Revisi"
                    value="<?= htmlspecialchars($buku['edisi'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label for="stok">Jumlah Stok</label>
                <input type="number" id="stok" name="stok" min="0"
                    placeholder="Masukkan jumlah stok"
                    value="<?= htmlspecialchars($buku['stok'] ?? '1') ?>" required>
            </div>

            <div class="form-group">
                <label for="cover">Cover Buku</label>

                <?php if ($isEdit && !empty($buku['cover'])): ?>
                    <p>Cover saat ini:</p>
                    <img src="../images/<?= htmlspecialchars($buku['cover']) ?>"
                        alt="Cover buku"
                        class="cover-preview">
                    <p class="subtitle">Kosongkan jika tidak ingin mengganti cover.</p>
                <?php endif; ?>

                <input type="file" id="cover" name="cover"
                    accept="image/*" <?= $isEdit ? '' : 'required' ?>>
            </div>

            <div class="button-group">
                <button type="submit"
                    name="<?= $isEdit ? 'update' : 'submit' ?>"
                    class="simpan">
                    <?= $isEdit ? 'Update Buku' : 'Simpan Buku' ?>
                </button>

                <a href="../index.php" class="kembali">Kembali</a>
            </div>

        </form>

        <?php
        // LOGIC TAMBAH DATA (INSERT)
        if (isset($_POST['submit'])) {
            $uploadDir = __DIR__ . "/../images/";
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $cover = time() . "_" . preg_replace('/[^a-zA-Z0-9._-]/', '_', basename($_FILES['cover']['name']));
            $path = $uploadDir . $cover;

            if (move_uploaded_file($_FILES['cover']['tmp_name'], $path)) {
                $data = [
                    'judul'    => $_POST['judul'],
                    'penulis'  => $_POST['penulis'],
                    'penerbit' => $_POST['penerbit'],
                    'edisi'    => $_POST['edisi'],
                    'stok'     => (int)$_POST['stok'],
                    'cover'    => $cover
                ];

                if ($bukuObj->addBook($data)) {
                    echo "<script>alert('Data berhasil disimpan'); window.location.href='../index.php';</script>";
                }
            } else {
                echo "<script>alert('Gagal mengunggah gambar cover buku');</script>";
            }
        }

        // LOGIC UPDATE DATA
        if (isset($_POST['update']) && $isEdit) {
            $cover = $buku['cover'];

            if (!empty($_FILES['cover']['name'])) {
                $uploadDir = __DIR__ . "/../images/";
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }

                $newCover = time() . "_" . preg_replace('/[^a-zA-Z0-9._-]/', '_', basename($_FILES['cover']['name']));
                $path = $uploadDir . $newCover;

                if (move_uploaded_file($_FILES['cover']['tmp_name'], $path)) {
                    $cover = $newCover;
                }
            }

            $data = [
                'judul'    => $_POST['judul'],
                'penulis'  => $_POST['penulis'],
                'penerbit' => $_POST['penerbit'],
                'edisi'    => $_POST['edisi'],
                'stok'     => (int)$_POST['stok'],
                'cover'    => $cover
            ];

            if ($bukuObj->updateBook($id, $data)) {
                echo "<script>alert('Data berhasil diperbarui'); window.location.href='../index.php';</script>";
            }
        }
        ?>
    </div>
</body>
</html>
