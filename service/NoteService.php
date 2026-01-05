<?php
require_once '../repository/NoteRepository.php';
require_once '../repository/ThemeRepository.php';
require_once '../entity/Theme.php';
class NoteService
{
    private $conn;
    private $noteRepo;
    private $themeRepo;

    public function __construct($conn)
    {
        $this->conn = $conn;
        $this->noteRepo = new NoteRepository($conn);
        $this->themeRepo = new ThemeRepository($conn);
    }

    public function addNote($note, $idtheme)
    {
        if ($idtheme === 0 || empty($note->getTitre()) || empty($note->getContenu())) {
            $_SESSION['errorNote'] = "Champ obligatoires !";
            $_SESSION['openModalAddNote'] = true;
            header("location: ../public/dashboard_user.php");
            exit;
        } else {
            $res = $this->themeRepo->getThemeById($idtheme);
            if ($res) {
                $theme = new Theme($res['titre'], $res['couleur'], $res['description']);
                $theme->setId($res['id']);
                $note->setTheme($theme);
                if (!$this->noteRepo->findNoteByTitre($note->getTitre(), $note->getTheme()->getId())) {
                    $this->noteRepo->addNote($note);
                    unset($_SESSION['errorNote']);
                    unset($_SESSION['openModalAddNote']);
                    header("location: ../public/dashboard_user.php");
                    exit;
                } else {
                    $_SESSION['errorTheme'] = "Cette titre existe déjà !";
                    $_SESSION['openModalAddNote'] = true;
                    header("location: ../public/dashboard_user.php");
                    exit;
                }
            }
        }
    }

    public function updateNote($note, $idtheme)
    {
        if ($idtheme === 0 || empty($note->getTitre()) || empty($note->getContenu())) {
            $_SESSION['errorNote'] = "Champ obligatoires !";
            $_SESSION['openModalAddNote'] = true;
            header("location: ../public/dashboard_user.php");
            exit;
        } else {
            $res = $this->themeRepo->getThemeById($idtheme);
            if ($res) {
                $theme = new Theme($res['titre'], $res['couleur'], $res['description']);
                $theme->setId($res['id']);
                $note->setTheme($theme);
                if (!$this->noteRepo->findNoteByTitre($note->getTitre(), $note->getTheme()->getId())) {
                    $this->noteRepo->updateNote($note);
                    unset($_SESSION['errorNote']);
                    unset($_SESSION['openModalAddNote']);
                    header("location: ../public/dashboard_user.php");
                    exit;
                } else {
                    $_SESSION['errorTheme'] = "Cette titre existe déjà !";
                    $_SESSION['openModalAddNote'] = true;
                    header("location: ../public/dashboard_user.php");
                    exit;
                }
            }
        }
    }

    public function deleteNote($idNote)
    {
        $this->noteRepo->deleteNote($idNote);
        header("location: ../public/dashboard_user.php");
        exit;
    }
}