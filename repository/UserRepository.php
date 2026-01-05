<?php
require_once '../entity/User.php';
class UserRepository
{
    private $conn;
    private $utilisateurRoleRepository;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function addUser($user)
    {
        $query = "insert into utilisateurs (nomComplet, nomUtilisateur, motDePasse)
        values (:nomComplet, :nomUtilisateur, :motDePasse)";
        $stm = $this->conn->prepare($query);

        $stm->execute([
            ':nomComplet' => $user->getNomComplet(),
            ':nomUtilisateur' => $user->getNomUtilisateur(),
            ':motDePasse' => $user->getMotDePasse()
        ]);

        $user->setId($this->conn->lastInsertId());
        return $user;
    }

    public function accepterUser($idUser)
    {
        $query = "update utilisateurs 
              set statut = 'actif' 
              where id = :id";
        $stm = $this->conn->prepare($query);
        return $stm->execute([
            ':id' => $idUser
        ]);
    }

    public function bloquerUser($idUser)
    {
        $query = "update utilisateurs 
              set statut = 'bloque' 
              where id = :id";
        $stm = $this->conn->prepare($query);
        return $stm->execute([
            ':id' => $idUser
        ]);
    }

    public function mettreEnAttente($idUser)
    {
        $query = "update utilisateurs 
              set statut = 'en_attente' 
              where id = :id";
        $stm = $this->conn->prepare($query);
        return $stm->execute([
            ':id' => $idUser
        ]);
    }


    public function findByUsername($username)
    {
        $query = "
                select u.id, u.nomcomplet, u.nomutilisateur, u.motDePasse, u.statut, r.role
                from utilisateurs u
                join utilisateurroles ur on u.id = ur.idutilisateur
                join roles r on ur.idrole = r.id
                where u.nomutilisateur = :username
            ";

        $stm = $this->conn->prepare($query);
        $stm->execute([
            ':username' => $username
        ]);

        $user = $stm->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            return $user;
        }
        return null;
    }


    public function getAllUsers()
    {
        $query = "
        select u.id, u.nomcomplet, u.nomutilisateur, u.statut, r.role
        from utilisateurs u
        join utilisateurroles ur on u.id = ur.idutilisateur
        join roles r on ur.idrole = r.id
    ";

        $stm = $this->conn->prepare($query);
        $stm->execute();

        return $stm->fetchAll(PDO::FETCH_ASSOC);
    }


    public function findById($id)
    {
        $query = "select * from utilisateurs where id = :id";
        $stm = $this->conn->prepare($query);

        $res = $stm->execute([
            ':id' => $id
        ]);

        $res = $stm->fetch();

        if ($res) {
            $user = new User($res['nomUtilisateur'], $res['motDePasse']);
            $user->setId($id);
            return $user;
        }
        return null;
    }

}
