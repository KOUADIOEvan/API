<?php
class Etudiant{
    // Connexion
    private $conn;
    // Table
    private $db_table = "etudiant";
    // Champs
    private $id;
    private $nom;
    private $prenom;
    private $email;
    private $classe;
    
    
    // Getter et Setter
public function getId(){
    return $this->id;
}
public function setId($id){
    $this->id = $id;    
}
public function getNom(){
    return $this->nom;
}
public function setNom($nom){
    $this->nom = $nom;    
}

public function getPrenom(){
    return $this->prenom;
}   

public function setPrenom($prenom){
    $this->prenom = $prenom;    
}

public function getEmail(){
    return $this->email;
}
public function setEmail($email){
    $this->email = $email;    
}

public function getClasse(){
    return $this->classe;
}
public function setClasse($classe){
    $this->classe = $classe;    
}


    // Connexion BD
    public function __construct($db){
        // connexion
        $this->conn = $db;
    }
    
    // Méthodes CRUD dans la classe Etudiant
    public function addEtudiant(){
        // Requête d'insertion
        $sql = "INSERT INTO $this->db_table (nom, prenom, email, classe) VALUES (?, ?, ?, ?)";
        $prep = $this->conn->prepare($sql);
        $prep ->bindValue(1, $this->nom);
        $prep ->bindValue(2, $this->prenom);
        $prep ->bindValue(3, $this->email);
        $prep ->bindValue(4, $this->classe);
        return $prep->execute();
        // A COMPLETER - Préparation de la requête - Passage de paramètres
        // Return résultat de la requête
 }

 public function getEtudiants(){

    $sql = "SELECT * FROM $this->db_table";
    $prep = $this->conn->prepare($sql);
    return $prep->fetchAll(PDO::FETCH_OBJ);


 }

 public function getUnEtudiant(){

    $sql = "SELECT * FROM $this->db_table WHERE id = ?";
    $prep = $this->conn->prepare($sql);
    $prep ->bindValue(1, $this->id);
    $prep->execute();
    return $prep->fetch(PDO::FETCH_OBJ);




 }

 public function delEtudiant(){
    $sql = "DELETE FROM $this->db_table WHERE id = ?";
    $prep = $this->conn->prepare($sql);
    $prep ->bindValue(1, $this->id);
    return $prep->execute();
    
 }

 public function updateEtudiant() {
    $sql = "UPDATE $this->db_table SET nom = ?, prenom = ?, email = ?, classe = ? WHERE id = ?";
    $prep = $this->conn->prepare($sql);
    $prep->BindValue(1, $this->nom);
    $prep->bindValue(2, $this->prenom);
    $prep->bindValue(3, $this->email);
    $prep->bindValue(4, $this->classe);
    $prep->bindValue(5, $this->id);
    return $prep->execute();

 }
}
?>