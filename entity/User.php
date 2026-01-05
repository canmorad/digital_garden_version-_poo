<?php

class User
{
    private $id;
    private $nomComplet;
    private $nomUtilisateur;
    private $motDePasse;
    private $statut;
    private $dateInscription;

    public function __construct($nomUtilisateur, $motDePasse)
    {
        $this->nomUtilisateur = $nomUtilisateur;
        $this->motDePasse = $motDePasse;
    }

    public function getId()
    {
        return $this->id;
    }

    public function getNomComplet()
    {
        return $this->nomComplet;
    }

    public function getNomUtilisateur()
    {
        return $this->nomUtilisateur;
    }

    public function getMotDePasse()
    {
        return $this->motDePasse;
    }

    public function getStatut()
    {
        return $this->statut;
    }

    public function getDateInscription()
    {
        return $this->dateInscription;
    }

    public function setStatut($statut)
    {
        $this->statut = $statut;
    }

    public function setId($id)
    {
        $this->id = $id;
    }
    public function setNomComplet($nomComplet)
    {
        $this->nomComplet = $nomComplet;
    }
}
