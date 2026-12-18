<?php
// Fungsi bantu: menampilkan teks dengan aman di HTML
function e($teks)
{
    return htmlspecialchars((string)$teks, ENT_QUOTES, 'UTF-8');
}

class Database
{
    private $db = "";
    private $servername = "sql209.infinityfree.com";
    private $username = "if0_43728596";
    private $password = "Asrama1234";
    private $dbname = "if0_43728596_asramadb";
    private $port = "3306";

    public function __construct()
    {
        try {
            $this->db = new PDO("mysql:host=$this->servername;port=$this->port;dbname=$this->dbname;charset=utf8mb4", $this->username, $this->password);
            $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            die("Connection failed: " . $e->getMessage());
        }
    }

    // membersihkan nama tabel / kolom (hanya huruf, angka, _ dan .)
    private function bersih($nama)
    {
        return preg_replace('/[^A-Za-z0-9_\.]/', '', $nama);
    }

    // membuat kondisi WHERE dengan placeholder, nilai dikumpulkan di $params
    private function kondisi($where, &$params)
    {
        $set = [];
        foreach ($where as $key => $value) {
            $set[] = $this->bersih($key) . "=?";
            $params[] = $value;
        }
        return implode(" AND ", $set);
    }

    public function show($tabel)
    {
        $tabel = $this->bersih($tabel);
        $query = $this->db->prepare("SELECT * FROM $tabel");
        $query->execute();
        return $query->fetchAll();
    }

    public function getWhere($tabel, $where)
    {
        $tabel = $this->bersih($tabel);
        $params = [];
        $cond = $this->kondisi($where, $params);
        $query = $this->db->prepare("SELECT * FROM $tabel WHERE $cond");
        $query->execute($params);
        return $query->fetchAll();
    }

    public function get($tabel, $where)
    {
        $tabel = $this->bersih($tabel);
        $params = [];
        $cond = $this->kondisi($where, $params);
        $query = $this->db->prepare("SELECT * FROM $tabel WHERE $cond LIMIT 1");
        $query->execute($params);
        return $query->fetch();
    }

    public function countWhere($tabel, $where)
    {
        $tabel = $this->bersih($tabel);
        $params = [];
        $cond = $this->kondisi($where, $params);
        $query = $this->db->prepare("SELECT * FROM $tabel WHERE $cond");
        $query->execute($params);
        return $query->rowCount();
    }

    public function del($tabel, $where)
    {
        $tabel = $this->bersih($tabel);
        $params = [];
        $cond = $this->kondisi($where, $params);
        $query = $this->db->prepare("DELETE FROM $tabel WHERE $cond");
        $query->execute($params);
        return $query->rowCount();
    }

    public function insert($table, $data = [])
    {
        try {
            $table = $this->bersih($table);
            $columnsArray = array_map([$this, 'bersih'], array_keys($data));
            $columnsString = implode(',', $columnsArray);
            $valuesArray = array_values($data);
            $valuesPlaceholder = rtrim(str_repeat('?,', count($valuesArray)), ',');
            $statement = $this->db->prepare("INSERT INTO $table ($columnsString) VALUES ($valuesPlaceholder)");
            $statement->execute($valuesArray);
            return 1;
        } catch (PDOException $e) {
            return 0;
        }
    }

    public function save($tabel, $setvals = [], $condition = [])
    {
        try {
            $tabel = $this->bersih($tabel);
            $params = [];
            $setExp = [];
            foreach ($setvals as $key => $value) {
                $setExp[] = $this->bersih($key) . "=?";
                $params[] = $value;
            }
            $setExp = implode(", ", $setExp);
            $setCondition = $this->kondisi($condition, $params);
            $stmt = $this->db->prepare("UPDATE $tabel SET $setExp WHERE $setCondition");
            $stmt->execute($params);
            return 1;
        } catch (Exception $e) {
            return 0;
        }
    }

    // SQL khusus. Untuk nilai dari pengguna, pakai tanda ? lalu isi $params
    // contoh: $db->sql("select * from pengumuman where judul like ?", ["%$cari%"]);
    public function sql($sql, $params = [])
    {
        $query = $this->db->prepare($sql);
        $query->execute($params);
        if ($query->columnCount() > 0) {
            return $query->fetchAll();
        }
        return [];
    }

    // id data terakhir yang di-insert
    public function lastId()
    {
        return $this->db->lastInsertId();
    }
}
?>
