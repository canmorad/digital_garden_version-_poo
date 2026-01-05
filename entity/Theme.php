<?php
class Theme
{
    private $id;
    private $user;
    private $titre;
     private $couleur;
    private $description;

    public function __construct($titre, $couleur, $description)
    {
        $this->titre = $titre;
        $this->couleur = $couleur;
        $this->description = $description;
    }

    public function getId()
    {
        return $this->id;
    }

    public function getTitre()
    {
        return $this->titre;
    }

    public function getUser()
    {
        return $this->user;
    }

    public function getCouleur()
    {
        return $this->couleur;
    }

    public function getDescription()
    {
        return $this->description;
    }

    public function setId($id)
    {
        $this->id = $id;
    }

    public function setUser($user)
    {
        $this->user = $user;
    }
}
