<?php
class Database
{
    protected $conn;
 
    public function __construct()
    {
        require __DIR__ . '/../config.php';
        $this->conn = new mysqli(
            $config["host"], $config["username"],
            $config["password"], $config["db_name"]
        );
        if ($this->conn->connect_error) {
            error_log($this->conn->connect_error);
            throw new RuntimeException("Koneksi database gagal.");
        }
        $this->conn->set_charset("utf8mb4");
    }
 
    public function query($sql)
    {
        return $this->conn->query($sql);
    }
 
        public function getArtikel()
{
    return $this->conn->query("SELECT * FROM artikel ORDER BY id DESC")
                      ->fetch_all(MYSQLI_ASSOC);
}
public function getArtikelById($id)
{
    $s = $this->conn->prepare("SELECT * FROM artikel WHERE id = ?");
    $s->bind_param("i", $id);
    $s->execute();
    return $s->get_result()->fetch_assoc();
}
public function insertArtikel($judul, $isi)
{
    $s = $this->conn->prepare("INSERT INTO artikel (judul, isi) VALUES (?, ?)");
    $s->bind_param("ss", $judul, $isi);
    return $s->execute();
}
public function updateArtikel($id, $judul, $isi)
{
    $s = $this->conn->prepare("UPDATE artikel SET judul = ?, isi = ? WHERE id = ?");
    $s->bind_param("ssi", $judul, $isi, $id);
    return $s->execute();
}
public function deleteArtikel($id)
{
    $s = $this->conn->prepare("DELETE FROM artikel WHERE id = ?");
    $s->bind_param("i", $id);
    return $s->execute();
}
public function findUserByEmail($email)
{
    $stmt = $this->conn->prepare(
        "SELECT id, nama, email, password_hash, role
         FROM users WHERE email = ? LIMIT 1"
    );
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc() ?: null;
}
 
public function registerUser($nama, $email, $passwordHash)
{
    $role = "user";
    $stmt = $this->conn->prepare(
        "INSERT INTO users (nama, email, password_hash, role)
         VALUES (?, ?, ?, ?)"
    );
    $stmt->bind_param("ssss", $nama, $email, $passwordHash, $role);
    return $stmt->execute();
}
public function getAllUsers()
{
    $result = $this->conn->query("SELECT id, nama, email FROM users");
    return $result->fetch_all(MYSQLI_ASSOC);
}
    public function getAllArticles()
    {
        $result = $this->conn->query(
            "SELECT id, judul, isi FROM artikel ORDER BY id DESC"
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }
 
    public function getArticleById($id)
    {
        $stmt = $this->conn->prepare(
            "SELECT id, judul, isi FROM artikel WHERE id = ? LIMIT 1"
        );
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc() ?: null;
    }
 
    public function createArticle($judul, $isi)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO artikel (judul, isi) VALUES (?, ?)"
        );
        $stmt->bind_param("ss", $judul, $isi);
        return $stmt->execute() ? $stmt->insert_id : false;
    }
 
    public function updateArticle($id, $judul, $isi)
    {
        $stmt = $this->conn->prepare(
            "UPDATE artikel SET judul = ?, isi = ? WHERE id = ?"
        );
        $stmt->bind_param("ssi", $judul, $isi, $id);
        return $stmt->execute();
    }
 
    public function deleteArticleById($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM artikel WHERE id = ?");
        $stmt->bind_param("i", $id);
        if (!$stmt->execute()) {
            return false;
        }
        return $stmt->affected_rows;
    }
}
?>
