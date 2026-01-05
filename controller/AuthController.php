<?php
require_once '../service/UserService.php';
require_once '../service/ThemeService.php';
require_once '../service/NoteService.php';
require_once '../config/Connection.php';
require_once '../entity/User.php';
require_once '../entity/Theme.php';
require_once '../entity/Note.php';
session_start();

class AuthController
{
    private $userService;
    private $themeService;
    private $noteService;

    public function __construct()
    {
        $this->userService = new UserService(Connection::getConnection());
        $this->themeService = new ThemeService(Connection::getConnection());
        $this->noteService = new NoteService(Connection::getConnection());
    }

    public function register()
    {
        if (isset($_POST['fullname'], $_POST['username'], $_POST['password'])) {
            $nomComplet = $_POST['fullname'];
            $username = $_POST['username'];
            $password = $_POST['password'];
            $user = new User($username, $password);
            $user->setNomComplet($nomComplet);
            $this->userService->addUser($user);
        }
    }
    public function login()
    {
        if (isset($_POST['login'])) {
            $username = $_POST['username'];
            $password = $_POST['password'];
            $user = new User($username, $password);
            $this->userService->findUser($user);
        }
    }

    public function theme()
    {
        $titre = $_POST['titre'];
        $description = $_POST['description'];
        $couleur = $_POST['couleur'];
        $theme = new Theme($titre, $couleur, $description);
        $this->themeService->addTheme($theme);
    }

    public function addNote()
    {
        $titre = $_POST['titre'];
        $idTheme = $_POST['categorie-value'];
        $importance = $_POST['importance-value'];
        $contenu = $_POST['contenu'];

        $note = new Note($titre, $importance, $contenu);
        $this->noteService->addNote($note, $idTheme);
    }

    public function updateNote()
    {
        $id = $_POST['idNote'];
        $titre = $_POST['titre'];
        $idTheme = $_POST['categorie-value'];
        $importance = $_POST['importance-value'];
        $contenu = $_POST['contenu'];

        $note = new Note($titre, $importance, $contenu);
        $note->setId($id);
        $this->noteService->updateNote($note, $idTheme);
    }

    public function deleteNote()
    {
        $idNote = $_POST['deleteNote'];
        $this->noteService->deleteNote($idNote);
    }

    public function cancelTheme()
    {
        unset($_SESSION['errorTheme']);
        unset($_SESSION['openModalAddTheme']);
        $_SESSION['openModalAddNote'] = true;
        header("location: ../public/dashboard_user.php");
    }

    public function closeNote()
    {
        unset($_SESSION['errorNote']);
        unset($_SESSION['openModalAddNote']);
        header("location: ../public/dashboard_user.php");
    }

    public function accepterUser(): void{
        $idUser = $_POST['idUser'];
        $this->userService->accepterUser($idUser);
    }

    public function bloquerUser(): void{
        $idUser = $_POST['idUser'];
        $this->userService->bloquerUser($idUser);
    }
}
