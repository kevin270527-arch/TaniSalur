<?php
class Database
{
    private $db = "";
    private $servername = "localhost";
    private $username = "root";
    private $password = "";
    private $dbname = "tanisalur_db";
    private $port="3306"; // 3306

    public function __construct()
    {

    try {
    $this->db = new PDO("mysql:host=$this->servername;port=$this->port;dbname=$this->dbname;charset=utf8mb4", $this->username, $this->password);
    $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $this->db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    } catch (Exception $e) {
    die ("Connection failed: " . $e->getMessage());
    }
}

public function show($tabel)
{
$query = $this->db->prepare("SELECT * FROM $tabel");
$query->execute();
$data = $query->fetchAll();
return $data;
}
public function getWhere($tabel,$where)
{
    $setCondition = [];
    $a = 0;
    foreach ($where as $key => $value) {
        $setCondition[$a] = $key."='".$value."'";
        $a++;
    }
    
    $setCondition = implode(" AND ", $setCondition);
    $s="SELECT * FROM $tabel where $setCondition";
    
    $query = $this->db->prepare($s);
    $query->execute();
    return $query->fetchAll();
}



public function get($tabel,$where)
{
    $setCondition = [];
    $a = 0;
   foreach ($where as $key => $value) {
        $setCondition[$a] = $key."='".$value."'";
        $a++;
    }
    
    $setCondition = implode(" AND ", $setCondition);
    $s="SELECT * FROM $tabel where $setCondition limit 1";
    
    $query = $this->db->prepare($s);
    $query->execute();
    return $query->fetch();
}

public function countWhere($tabel,$where)
{
    $setCondition = [];
    $a = 0;
    foreach ($where as $key => $value) {
        $setCondition[$a] = $key."='".$value."'";
        $a++;
    }
    
    $setCondition = implode(" AND ", $setCondition);
    $query = $this->db->prepare("select * from $tabel where $setCondition");
    $query->execute();
    return $query->rowCount();
}


public function del($tabel,$where)
{
    $setCondition = [];
    $a = 0;
    foreach ($where as $key => $value) {
        $setCondition[$a] = $key."='".$value."'";
        $a++;
    }
    
    $setCondition = implode(" AND ", $setCondition);
    
    $query = $this->db->prepare("DELETE FROM $tabel where $setCondition");
    //$query->bindParam(1, $kd_siswa);
    $query->execute();
    return $query->rowCount();
}

public function insert($table, $data = [])
{

try {
    $columnsArray = array_keys($data);
    $columnsString = implode(',', $columnsArray);
    $valuesArray = array_values($data);
    $valuesCount = count($valuesArray);
    $valuesPlaceholder = '';
    for ($i=0; $i < $valuesCount; $i++) {
        $valuesPlaceholder .= '?,';
    }
    $valuesPlaceholder = rtrim($valuesPlaceholder, ',');
    $query = "INSERT INTO $table ($columnsString) VALUES ($valuesPlaceholder)";
    $statement = $this->db->prepare($query);
    $statement->execute($valuesArray);
    return 1;
} catch (\PDOException $e) {
return 0;
    die("Insert failed: " . $e->getMessage());
}

}

public function save($tabel, $setvals=[], $condition=[]){
    try {
        $setExp = [];
        $i = 0;
        foreach ($setvals as $key => $value) {
            $setExp[$i] = $key."='".$value."'";
            $i++;
        }
            $setExp = implode(", ", $setExp);
            $setCondition = [];
            $a = 0;
        foreach ($condition as $key => $value) {
            $setCondition[$a] = $key."='".$value."'";
            $a++;
        }
        
        $setCondition = implode(" AND ", $setCondition);
        $stmt = $this->db->prepare("UPDATE $tabel SET $setExp WHERE $setCondition");
        $stmt->execute();
        return 1;
    } catch (Exception $e) {
        return 0;
        echo $e->getMessage();
    }
}

public function sql($sql, $params = [])
{
$query = $this->db->prepare($sql);
$query->execute($params);
$data = $query->fetchAll();
return $data;
}


public function prosesPermintaan($id, $aksi)
{
    try {

        // Memulai transaksi database
        $this->db->beginTransaction();

        // Mengambil pesanan dan mengunci barisnya
        $stmt = $this->db->prepare("
            SELECT *
            FROM permintaan
            WHERE id_permintaan = ?
            FOR UPDATE
        ");
        $stmt->execute([$id]);
        $permintaan = $stmt->fetch();

        if (!$permintaan) {
            $this->db->rollBack();
            return "tidak_ditemukan";
        }

        // Pesanan hanya bisa diproses satu kali
        if ($permintaan['status'] != 'Menunggu') {
            $this->db->rollBack();
            return "sudah_diproses";
        }

        // PROSES TOLAK
        if ($aksi == 'tolak') {

            $stmt = $this->db->prepare("
                UPDATE permintaan
                SET status = 'Tidak Disetujui'
                WHERE id_permintaan = ?
            ");
            $stmt->execute([$id]);

            $this->db->commit();
            return "ditolak";
        }

        // PROSES SETUJU
        if ($aksi != 'setuju') {
            $this->db->rollBack();
            return "aksi_tidak_valid";
        }

        // Menentukan jenis produk
        if (!empty($permintaan['id_panen'])) {

            $tabel = "panen_gabah";
            $kolomID = "id_panen";
            $idProduk = $permintaan['id_panen'];

        } elseif (!empty($permintaan['id_beras'])) {

            $tabel = "panen_beras";
            $kolomID = "id_beras";
            $idProduk = $permintaan['id_beras'];

        } else {

            $this->db->rollBack();
            return "produk_tidak_ditemukan";
        }

        // Mengambil stok produk dan menguncinya
        $stmt = $this->db->prepare("
            SELECT stok_tersedia
            FROM $tabel
            WHERE $kolomID = ?
            FOR UPDATE
        ");
        $stmt->execute([$idProduk]);
        $produk = $stmt->fetch();

        if (!$produk) {
            $this->db->rollBack();
            return "produk_tidak_ditemukan";
        }

        $stok = (float) $produk['stok_tersedia'];
        $jumlah = (float) $permintaan['jumlah_diminta'];

        // Memastikan stok mencukupi
        if ($jumlah <= 0 || $stok < $jumlah) {
            $this->db->rollBack();
            return "stok_kurang";
        }

        // Mengurangi stok sekaligus memperbarui status stok
        $stmt = $this->db->prepare("
            UPDATE $tabel
            SET
                stok_tersedia = stok_tersedia - ?,
                status = CASE
                    WHEN stok_tersedia - ? <= 0 THEN 'Habis'
                    ELSE 'Tersedia'
                END
            WHERE $kolomID = ?
              AND stok_tersedia >= ?
        ");

        $stmt->execute([
            $jumlah,
            $jumlah,
            $idProduk,
            $jumlah
        ]);

        if ($stmt->rowCount() != 1) {
            $this->db->rollBack();
            return "stok_gagal";
        }

        // Mengubah status pesanan
        $stmt = $this->db->prepare("
            UPDATE permintaan
            SET status = 'Disetujui'
            WHERE id_permintaan = ?
              AND status = 'Menunggu'
        ");
        $stmt->execute([$id]);

        if ($stmt->rowCount() != 1) {
            $this->db->rollBack();
            return "status_gagal";
        }

        // Menyimpan semua perubahan
        $this->db->commit();

        return "berhasil";

    } catch (PDOException $e) {

        if ($this->db->inTransaction()) {
            $this->db->rollBack();
        }

        return "gagal";
    }
}


}
?>