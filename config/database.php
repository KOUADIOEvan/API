<?php
class Database {
    private $host = "localhost";
    private $database_name = "api_rest_etudiant";
    private $username = "root";
    private $password = "";
    public $conn;
    public function getConnexion(){
        $this->conn = null;
        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->database_name, $this->username, $this->password);
            $this->conn->exec("set names utf8");
        } catch(PDOException $exception){
            // Ne jamais afficher le message d'erreur brut (fuite d'information)
            error_log($exception->getMessage());
            http_response_code(500);
            echo "Connexion BD impossible.";
        }
        return $this->conn;
    }
}  
?>