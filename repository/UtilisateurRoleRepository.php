<?php
require_once 'config/Connection.php';
class UserRepository{
    private $conn ;

    public function __construct(){
        $this->conn = Connection::getConnection();
    }

    public function findByRole($role){
       $query = "select * from roles where rolr:role";
       $stm = $this->conn->prepare($query);

       $rowRole = $stm->execute([
        ':role' => $role
       ]);

       $rowRole = $stm->fetch();

        if ($rowRole) {
            return $rowRole;
        }

        return null;

    }
}
