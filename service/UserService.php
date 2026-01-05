<?php
require_once '../repository/UserRepository.php';
require_once '../entity/User.php';
require_once '../entity/UserRole.php';
require_once '../repository/roleRepository.php';
require_once '../repository/UserRoleRepository.php';


class UserService
{
    private $conn;
    private $userRepo;
    private $roleRepo;
    private $userRoleRepo;

    public function __construct($conn)
    {
        $this->conn = $conn;
        $this->userRepo = new UserRepository($conn);
        $this->roleRepo = new RoleRepository($conn);
        $this->userRoleRepo = new UserRoleRepository($conn);
    }
    public function addUser($user)
    {
        if (empty($user->getNomComplet()) || empty($user->getNomUtilisateur()) || empty($user->getMotDePasse())) {
            $_SESSION["errorMessage"] = "Identifiants incorrects !";
            header("location: ../public/register.php");
        }

        if ($this->userRepo->findByUsername($user->getNomUtilisateur())) {
            $_SESSION["errorMessage"] = "(Utilisateur déjà pris)";
            $_SESSION["nomComplet"] = $user->getNomComplet();
            $_SESSION["username"] = $user->getNomUtilisateur();
            $_SESSION["password"] = $user->getMotDePasse();
            header("location: ../public/register.php");
        } else {
            $util = $this->userRepo->addUser($user);
            $role = $this->roleRepo->findByRole('gardener');
            $userRole = new UserRole($util, $role);
            $this->userRoleRepo->addUserRole($userRole);

            unset($_SESSION["errorMessage"]);
            unset($_SESSION["nomComplet"]);
            unset($_SESSION["username"]);
            unset($_SESSION["password"]);
            header("location: ../public/login.php");
        }
    }

    public function accepterUser($idUser): void{
       
        $this->userRepo->accepterUser($idUser);
        header("location: ../public/dashboard_admine.php");
    }

    public function bloquerUser($idUser): void{
       
        $this->userRepo->bloquerUser($idUser);
        header("location: ../public/dashboard_admine.php");
    }

    public function findUser($user)
    {
        if (empty($user->getNomUtilisateur()) || empty($user->getMotDePasse())) {
            $_SESSION["errorLogin"] = "Identifiants incorrects !";
            header("location: ../public/login.php");
        }

        $resUser = $this->userRepo->findByUsername($user->getNomUtilisateur());
        if ($resUser) {
            if ($user->getMotDePasse() === $resUser['motDePasse']) {
                if ($resUser['statut'] === 'actif' && $resUser['role'] === 'gardener') {
                    $_SESSION["idUser"] = $resUser["id"];
                    $_SESSION["nom"] = $resUser["nom"];
                    unset($_SESSION["errorLogin"]);
                    header("location: ../public/dashboard_user.php");
                } elseif ($resUser['statut'] === 'actif' && $resUser['role'] === 'admine') {
                    $_SESSION["idUser"] = $resUser["id"];
                    $_SESSION["nom"] = $resUser["nom"];
                    unset($_SESSION["errorLogin"]);
                    header("location: ../public/dashboard_admine.php");
                } else {
                    $_SESSION["errorLogin"] = "Le compte n'est pas actif !";
                    header("location: ../public/login.php");
                }
            } else {
                $_SESSION["errorLogin"] = "Identifiants incorrects !";
                header("location: ../public/login.php");
            }
        } else {
            $_SESSION["errorLogin"] = "Identifiants incorrects !";
            header("location: ../public/login.php");
        }
    }
}


