<?php
abstract class Ouvrage
{
    private $id;
    private $titre;
    private $auteur;
    private $annee_publication;
    private $nombre_exempllaires;
    protected array $categories;

    public function __construct($id,$titre,$auteur,$anne_publication,$nombre_exempllaires,$categories=[]){
         $this->id=$id;
         $this->titre=$titre;
         $this->auteur=$auteur;
         $this->annee_publication=$anne_publication;
         $this->nombre_exempllaires=$nombre_exempllaires;
         $this->categories=$categories;
    }

     abstract public function getDureePret(): int;
}