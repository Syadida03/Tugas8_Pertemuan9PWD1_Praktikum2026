<?php
require_once __DIR__ . "/../model/database.php";

class Buku
{
    protected $db;

    function __construct()
    {
        $this->db = new Database();
    }

    // method untuk mengambil seluruh data buku dalam table books
    function getAllBooks()
    {
        return $this->db->table('books')->get();
    }

    // method untuk mengambil data buku berdasarkan id dalam table books
    function getBookById($id)
    {
        return $this->db->table('books')->where(['id' => $id])->get();
    }

    // method untuk menambah data pada table books
    function addBook($data)
    {
        return $this->db->table('books')->insert($data);
    }

    // method untuk mengupdate data pada table books berdasarkan id
    function updateBook($id, $data)
    {
        return $this->db->table('books')->where(['id' => $id])->update($data);
    }

    // method untuk menghapus data pada table books berdasarkan id
    function deleteBook($id)
    {
        return $this->db->table('books')->where(['id' => $id])->delete();
    }
}
?>
