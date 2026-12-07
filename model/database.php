<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'db_perpustakaan');

class Database
{
    protected $mysqli;
    protected $query;

    function __construct()
    {
        $this->mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

        if ($this->mysqli->connect_errno) {
            echo "Koneksi Gagal: " . $this->mysqli->connect_error;
        }
    }

    // method membuat query menampilkan seluruh data dalam table
    function table($table)
    {
        $this->query = "SELECT * FROM $table";
        return $this;
    }

    // method membuat query where
    public function where($arr = array())
    {
        $sql = ' WHERE ';

        if (count($arr) == 1) {
            foreach ($arr as $key => $value) {
                $safe_val = is_numeric($value) ? (int)$value : "'" . $this->mysqli->real_escape_string($value) . "'";
                $sql .= $key . ' = ' . $safe_val;
            }
        } else {
            foreach ($arr as $key => $value) {
                $safe_val = $this->mysqli->real_escape_string($value);
                $sql .= $key . " = '" . $safe_val . "' AND ";
            }
            $sql = substr($sql, 0, -5);
        }

        $this->query .= $sql;
        return $this;
    }

    // method untuk eksekusi query SELECT
    function get()
    {
        $result = $this->mysqli->query($this->query);

        if (!$result) {
            die("Query gagal: " . $this->mysqli->error);
        }
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // method membuat query insert data
    public function insert($arr = array())
    {
        $this->query = str_replace('SELECT * FROM', 'INSERT INTO', $this->query);

        $columns = '';
        $vals = '';

        foreach ($arr as $key => $value) {
            $columns .= $key . ", ";
            $safe_val = $this->mysqli->real_escape_string($value);
            $vals .= "'" . $safe_val . "', ";
        }

        $this->query .= " (" . substr($columns, 0, -2) . ") VALUES (" . substr($vals, 0, -2) . ")";

        $q = $this->mysqli->prepare($this->query) or die($this->mysqli->error);

        if ($q->execute()) {
            return true;
        }
        return false;
    }

    // method membuat query update data berdasarkan id
    function update($arr = array())
    {
        $this->query = str_replace('SELECT * FROM', 'UPDATE', $this->query);
        $part = explode(' WHERE ', $this->query);

        $val = '';
        foreach ($arr as $key => $value) {
            $safe_val = $this->mysqli->real_escape_string($value);
            $val .= $key . " = '" . $safe_val . "', ";
        }

        $this->query = $part[0] . " SET " . substr($val, 0, -2) . " WHERE " . $part[1];

        $q = $this->mysqli->prepare($this->query) or die($this->mysqli->error);

        if ($q->execute()) {
            return true;
        }
        return false;
    }

    // method membuat query delete data berdasarkan id
    function delete()
    {
        $this->query = str_replace('SELECT *', 'DELETE', $this->query);

        $q = $this->mysqli->prepare($this->query) or die($this->mysqli->error);

        if ($q->execute()) {
            return true;
        }
        return false;
    }
}
?>
