<?php
 class Prets{
    private $id;
    private DateTime $dateSortie;
    private DateTime $dateRetourPrevue;
    private ?DateTime $dateRetourReel;

    public function __construct($id,$dateSortie,$dateRetourPrevue,$dateRetourReel)
    {
        $this->id=$id;
        $this->dateSortie=$dateSortie;
        $this->dateRetourPrevue=$dateRetourPrevue;
        $this->dateRetourReel=$dateRetourReel;

    }

    public function estRetard():bool{
        $dateCurrent=new DateTime();
        if($dateCurrent>$this->dateRetourPrevue && $this->dateRetourReel== null)
            return true;
        else {
            return false;
        }
    }
    public function enregistrerRetour( DateTime $date){
        if($this->dateRetourReel ==null){
            $this->dateRetourReel=$date;
        }
        else{
            throw new Exception("il est déja retourné");
        }
    }
 }
