<?php 

class ContactModel {
    private int $id; 
    private $nom;
    private $prenom;
    private $email;
    private $telephone;

    //j ai mis id à -1 par defaut ca permet de ne pas avoir besoin d'initialiser id lorsque que l on cree un objet ContactModel
    //cependant dans create de ContactDao je m occupe de set l'id par celui attribué par la BDD
    public function __construct(string $nom,string $prenom, string $email,string $telephone, ?int $id=-1){
       $this->id=$id; 
       $this->nom=$nom;
       $this->prenom=$prenom;
       $this->email=$email;
       $this->telephone=$telephone;
    }

    //getters et setters basique 
    //Idée d'amelioration utiliser des regex pour verifier que les nom prenom email et telephone ait une certaine coherence
    


    public function setId(int $id) {
        $this->id=$id;
    }

    public function setNom(string $nom) {
        $this->nom=$nom;
    }

    public function setPrenom(string $prenom) {
        $this->prenom=$prenom;
    }

    public function setEmail(string $email) {
        $this->email=$email;
    }

    public function setTelephone(string $telephone) {
        $this->telephone=$telephone;
    }

    public function getId(): int {
        return $this->id;
    }

    public function getNom(): string {
        return $this->nom;
    }

    public function getPrenom(): string {
        return $this->prenom;
    }
    
    public function getEmail(): string {
        return $this->email;
    }

    public function getTelephone(): string {
        return $this->telephone;
    }



}




?>