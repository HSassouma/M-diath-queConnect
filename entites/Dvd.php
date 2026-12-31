<?php

class Dvd extends Ouvrage
{
    private int $dureeMinutes;
    public $type_ouvrage="dvd";

    public function __construct($id, $titre, $auteur, $anne_publication, $nombre_exempllaires, int $dureeMinutes)
    {
        parent::__construct($id, $titre, $auteur, $anne_publication, $nombre_exempllaires);

        if ($dureeMinutes <= 0) {
            throw new InvalidArgumentException("La durée du DVD doit être positive.");
        }

        $this->dureeMinutes = $dureeMinutes;
    }

    public function getDureePret(): int
    {
        return 7;
    }

    public function getDureeMinutes(): int
    {
        return $this->dureeMinutes;
    }

    public function setDureeMinutes(int $dureeMinutes)
    {
        if ($dureeMinutes <= 0) {
            throw new InvalidArgumentException("La durée du DVD doit être positive.");
        }

        $this->dureeMinutes = $dureeMinutes;
    }
}