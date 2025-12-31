<?php
require_once 'config/Connection.php';
class UserRepository{
    private $conn ;

    public function __construct(){
        $this->conn = Connection::getConnection();
    }

    public function addUser($user){
       $query = "insert into Utilisateurs (nomComplet, nomUtilisateur, motDePasse)
        values (:nomComplet, :nomUtilisateur, :motDePasse)";
       $stm = $this->conn->prepare($query);

       $stm->execute([
        ':nomComplet' => $user->getNomComplet(),
        ':nomUtilisateur' => $user->getNomUtilisateur(),
        ':motDePasse' => $user->getMotDePasse(),
       ]);
    }
}
