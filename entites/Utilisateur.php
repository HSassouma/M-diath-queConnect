<?php

class Utilisateur
{
    private $id;
    private $name;
    private $prenom;
    private $email;
    private $password;
    private $role;

    public function __construct($id, $nom, $prenom, $email, $password, $role="admin")
    {
        $this->id = $id;
        $this->name = $nom;
        $this->prenom = $prenom;
        $this->email = $email;
        $this->password = $password;
        $this->role = $role;

    }
    public function getId(){
        return $this->id;
    }

    public function getName()
    {
        return $this->name;
    }
    public function getPrenom()
    {
        return $this->prenom;

    }
public function getEmail()
{
    return $this->email;    
}
public function getRole(){
    return $this->role;
}   

}