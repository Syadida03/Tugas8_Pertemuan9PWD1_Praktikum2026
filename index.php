<!DOCTYPE html>
<head>
    <title>Data Buku Bacaku - Perpustakaan</title>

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
            max-width: 1100px;
            margin: auto;
        }

        .header {
            margin-bottom: 25px;
        }

        h1 {
            margin-bottom: 10px;
            font-size: 28px;
        }

        .header p {
            color: #777;
            font-size: 14px;
            line-height: 1.6;
        }

        .tambah {
            display: inline-block;
            background-color: #333;
            color: white;
            text-decoration: none;
            padding: 10px 15px;
            border-radius: 5px;
            font-size: 14px;
            margin-top: 10px;
        }

        .tambah:hover {
            background-color: #555;
        }

        .table-container {
            background-color: white;
            border: 1px solid #e5e5e5;
            border-radius: 8px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 780px;
        }

        th {
            background-color: #f0f0f0;
            font-size: 14px;
            font-weight: 600;
            color: #444;
        }

        th,
        td {
            padding: 14px;
            border-bottom: 1px solid #eee;
            text-align: center;
        }

        td {
            font-size: 14px;
        }

        .judul {
            text-align: left;
            font-weight: 600;
        }

        img {
            width: 65px;
            border-radius: 4px;
        }

        tr:last-child td {
            border-bottom: none;
        }

        .aksi {
            white-space: nowrap;
        }

        button {
            padding: 7px 11px;
            border: none;
            border-radius: 4px;
            font-size: 13px;
            cursor: pointer;
        }

        .edit {
            background-color: #eee;
            color: #333;
        }

        .edit:hover {
            background-color: #ddd;
        }

        .hapus {
            background-color: #fce8e8;
            color: #c0392b;
        }

        .hapus:hover {
            background-color: #f5d5d5;
        }

        form {
            display: inline;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>Data Buku Bacaku</h1>
            <p>Kelola Library Buku.</p>

            <a href="crud/form.php" class="tambah">+ Tambah Buku</a>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Cover</th>
                        <th>Judul Buku</th>
                        <th>Penulis</th>
                        <th>Penerbit</th>
                        <th>Edisi</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    require_once "controller/buku.php";

                    $buku = new Buku();
                    $datas = $buku->getAllBooks();
                    $i = 1;

                    foreach ($datas as $data) {
                    ?>
                        <tr>
                            <td><?= $i++ ?></td>
                            <td>
                                <img src="images/<?= htmlspecialchars($data['cover']) ?>" alt="Cover Buku">
                            </td>
                            <td class="judul"><?= htmlspecialchars($data['judul']) ?></td>
                            <td><?= htmlspecialchars($data['penulis']) ?></td>
                            <td><?= htmlspecialchars($data['penerbit']) ?></td>
                            <td><?= htmlspecialchars($data['edisi']) ?></td>
                            <td><?= (int)$data['stok'] ?></td>
                            <td class="aksi">
                                <a href="crud/form.php?id=<?= (int)$data['id'] ?>">
                                    <button type="button" class="edit">Edit</button>
                                </a>

                                <form action="crud/delete.php" method="post" onsubmit="return confirm('Buku ini akan dihapus. Apa Anda Yakin?')">
                                    <input type="hidden" name="id" value="<?= (int)$data['id'] ?>">
                                    <button type="submit" class="hapus">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>
