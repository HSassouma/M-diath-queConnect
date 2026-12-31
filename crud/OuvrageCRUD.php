<?php

class Ouvrage_crud
{
    private Ouvrage $ouvrage;
    private Connexion $pdo;

    public function __construct(Ouvrage $ouvrage, Connexion $pdo)
    {
        $this->ouvrage = $ouvrage;
        $this->pdo = $pdo;
    }

    public function ajouter()
    {
        // If ISBN exists → insert with ISBN
        if ($this->ouvrage->getIsbn()) {

            $sql = "INSERT INTO ouvrage (titre,auteur,annee_publication,isbn,)
                    VALUES (:titre,:auteur,:annee_publication,:isbn,)";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                "titre" => $this->ouvrage->getTitre(),
                "auteur" => $this->ouvrage->getAuteur(),
                "annee_publication" => $this->ouvrage->getAnneePublication(),
                "isbn" => $this->ouvrage->getIsbn()
            ]);

        } else {

            // Insert without ISBN
            $sql = "INSERT INTO ouvrage (titre,auteur,annee_publication,duree_minutes)
                    VALUES (:titre,:auteur,:annee_publication,:duree_minutes)";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                "titre" => $this->ouvrage->getTitre(),
                "auteur" => $this->ouvrage->getAuteur(),
                "annee_publication" => $this->ouvrage->getAnneePublication(),
                "duree_minutes" => $this->ouvrage->getDureeMinutes()
            ]);
        }

        return $stmt->rowCount() > 0;
    }
    public function supprimer(){
        $sql="delete from ouvrage where id=:id;";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            "id"=>$this->ouvrage->getId()
            ]);
            return $stmt->rowCount() > 0;
    }

    
}