<?php
class ThemeRepository
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function addTheme($theme)
    {
        $query = "insert into themes(idUtilisateur, titre, couleur, description) values(:idUtilisateur, :titre, :couleur, :description)";
        $stm = $this->conn->prepare($query);
        $stm->execute([
            ':idUtilisateur' => $theme->getUser()->getId(),
            ':titre' => $theme->getTitre(),
            ':couleur' => $theme->getCouleur(),
            ':description' => $theme->getDescription()
        ]);
    }

    public function findThemeByTitre($titre, $idUser)
    {
        $query = "select * from themes where titre = :titre and idUtilisateur = :idUser";
        $stm = $this->conn->prepare($query);
        $stm->execute([
            ':titre' => $titre,
            'idUser' => $idUser
        ]);
        $res = $stm->fetch();
        if ($res)
            return $res;
        return null;
    }

    public function getThemeById($idTheme)
    {
        $query = "select * from themes where id = :idTheme";
        $stm = $this->conn->prepare($query);
        $stm->execute([
            ':idTheme' => $idTheme,
            
        ]);
        $theme = $stm->fetch();
        if ($theme)
            return $theme;
        return null;
    }

    public function getAllThemes($idUser)
    {
        $query = "select * from themes where idUtilisateur = :idUser";
        $stm = $this->conn->prepare($query);
        $stm->execute([
            'idUser' => $idUser
        ]);
        $themes = $stm->fetchAll(PDO::FETCH_ASSOC);
        if ($themes)
            return $themes;
        return null;
    }
}