<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../models/ContactModel.php';

class ContactDao {

private PDO $pdo;

public function __construct()
{
    global $dsn,$user,$password,$options;
    $this->pdo=new PDO($dsn,$user,$password,$options);
}

//transforme un array en objet ContactModel
public function fromArray(array $data): ContactModel {
        return new ContactModel($data['nom'], $data['prenom'], $data['email'], $data['telephone'], $data['id']);
    }


public function getAll(): array {
    //prepare la requete
    $statement = $this->pdo->prepare("SELECT * FROM contacts");
    //l execute
    $statement->execute();
    // https://www.php.net/manual/fr/pdostatement.fetchall.php
    //PDOStatement::fetchAll , FETCH_ASSOC donc retourne tt les resultats de la requete sous la formes d'un tableau, chaque indice du tableau est un resultat ici chaque resultat sera un array donc au final on a un tableau de tableau 
    $rows = $statement->fetchAll(PDO::FETCH_ASSOC);
    //Ici je m occupe d'enregistrer tout les array sous forme de ContactModel dans un tableau de ContactModel
    $contacts = [];
    foreach ($rows as $row) {
        $contacts[] = $this->fromArray($row);
    }
    return $contacts;
}


public function getById(int $id): ?ContactModel {
    $statement = $this->pdo->prepare("SELECT id,nom,prenom,email,telephone FROM contacts WHERE id= :id");
    $statement->execute([':id' => $id]);
    //On est censé avoir un seul resultat donc fetch et pas fetchAll
    $row = $statement->fetch(PDO::FETCH_ASSOC);
    //Renvoi null si il n'y a pas d'id coresspondant dans la bdd 
    return $row ? $this->fromArray($row) : null;
}

public function create(ContactModel $cm){
    $statement = $this->pdo->prepare("INSERT INTO contacts (nom, prenom, email, telephone) VALUES (:nom, :prenom, :email, :telephone)");
    $statement->execute([':nom' => $cm->getNom(),
                         ':prenom' => $cm->getPrenom(),
                         ':email' => $cm->getEmail(),
                         ':telephone' => $cm->getTelephone(),              
    
]);
    $cm->setId( (int)$this->pdo->lastInsertId() );
}

public function update(ContactModel $cm){
    $statement = $this->pdo->prepare("UPDATE contacts SET nom = :nom, prenom = :prenom, email = :email, telephone = :telephone WHERE id = :id");
     $statement->execute([':nom' => $cm->getNom(),
                         ':prenom' => $cm->getPrenom(),
                         ':email' => $cm->getEmail(),
                         ':telephone' => $cm->getTelephone(),  
                         ':id' => $cm->getId()
]);
}

public function delete(int $id): bool{
    $statement = $this->pdo->prepare("DELETE FROM contacts where id= :id");
    return $statement->execute([':id' => $id]);
}


}



























?>