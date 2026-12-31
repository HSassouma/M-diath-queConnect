<?php

class adherent
{
    private $id;
    private $name;
    private $prenom;
    private $email;
    private $tele;
    private $statut;
    public function __construct($id, $name, $prenom, $email, $tele, $statut)
    {
        $this->id = $id;
        $this->name = $name;
        $this->prenom = $prenom;
        $this->email = $email;
        $this->tele = $tele;
        $this->statut = $statut;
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
    public function getTele()
    {
        return $this->tele;
    }
    public function getStatut()
    {
        return $this->statut;
    }


}