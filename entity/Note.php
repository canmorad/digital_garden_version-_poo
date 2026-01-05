<?php
class Note
{
    private $id;
    private $theme;
    private $titre;
    private $importance;
    private $contenu;

    public function __construct($titre, $importance, $contenu)
    {
        $this->titre = $titre;
        $this->importance = $importance;
        $this->contenu = $contenu;
    }

    public function getId(){
        return $this->id;
    }

    public function getTitre(){
        return $this->titre;
    }

    public function getImportance(){
        return $this->importance;
    }

    public function getContenu(){
        return $this->contenu;
    }

    public function getTheme(){
        return $this->theme;
    }

    public function setId($id){
        $this->id = $id;
    }

    public function setTheme($theme){
        $this->theme = $theme;
    }
}

