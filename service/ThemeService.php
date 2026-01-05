<?php

require_once '../repository/ThemeRepository.php';
require_once '../repository/UserRepository.php';
class ThemeService
{
    private $conn;
    private $themeRepo;
    private $userRepo;
    public function __construct($conn)
    {
        $this->conn = $conn;
        $this->themeRepo = new ThemeRepository($conn);
        $this->userRepo = new UserRepository($conn);
    }

    public function addTheme($theme)
    {
        if (empty($theme->getTitre()) || empty($theme->getDescription()) || empty($theme->getCouleur())) {
            $_SESSION['errorTheme'] = "Champ obligatoires !";
            $_SESSION['openModalAddNote'] = true;
            $_SESSION['openModalAddTheme'] = true;
            header("location: ../public/dashboard_user.php");
            exit;
        } else {
            if (!$this->themeRepo->findThemeByTitre($theme->getTitre() ,$_SESSION["idUser"])) {
                $user = $this->userRepo->findById($_SESSION['idUser']);
                if ($user) {
                    $theme->setUser($user);
                    $this->themeRepo->addTheme($theme);
                    unset($_SESSION['errorTheme']);
                    unset($_SESSION['openModalAddNote']);
                    header("location: ../public/dashboard_user.php");
                    exit;
                }
            } else {
                $_SESSION['errorTheme'] = "Cette catégorie existe déjà !";
                $_SESSION['openModalAddNote'] = true;
                $_SESSION['openModalAddTheme'] = true;
                header("location: ../public/dashboard_user.php");
                exit;
            }
        }
    }
}


