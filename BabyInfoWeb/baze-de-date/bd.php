<?php
// baze-de-date/bd.php
class DataBase_MySQL {
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "babyinfoweb";
    private $pdo;
    private $stmt;
    public $Record = [];

    public function connect() {
        try {
            $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->dbname . ";charset=utf8mb4";
            $this->pdo = new PDO($dsn, $this->user, $this->pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]);
        } catch (PDOException $e) {
            die("Eroare legătură BD: " . $e->getMessage());
        }
    }

    public function query($sql, $params = []) {
        $this->stmt = $this->pdo->prepare($sql);
        $this->stmt->execute($params);
    }

    public function next_record() {
        $this->Record = $this->stmt->fetch();
        return $this->Record !== false;
    }
}
?>