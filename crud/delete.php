<!-- LOGIC DELETE DATA -->
 <?php
 require_once __DIR__ . "/../controller/buku.php";
 $buku = new Buku();

 if(isset($_POST['id'])){
    $id = $_POST['id'];
    $buku->deleteBook($id);

    echo "<script>
    alert('DATA BERHASIL DIHAPUS.');
    window.location.href='../index.php';
    </script>";
 } else { // jika button tidak mengirimkan id
    echo "<script>
        alert('ID BUKU TIDAK DITEMUKAN.');
        window.location.href='../index.php';
    </script>";
 } 
 ?>