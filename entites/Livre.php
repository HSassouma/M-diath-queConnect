<?php

class Livre extends Ouvrage
{
    private $isbn;
     public $type_ouvrage="livre";
    public function __construct($id, $titre, $auteur, $annee_publication, $nombre_exempllaires, $categories, $isbn)
    {
        parent::__construct($id, $titre, $auteur, $annee_publication, $nombre_exempllaires, $categories);
        $this->isbn = $isbn;
    }
        public function getDureePret():int
        {
            return 21;
        }

        public function getIsbn()
        {
            return $this->isbn;
        }
    }