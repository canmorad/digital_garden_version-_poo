<?php

class NoteRepository
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function addNote($note)
    {
        $query = "insert into notes (idTheme, titre, importance, contenu)
                  values (:idTheme, :titre, :importance, :contenu)";
        $stm = $this->conn->prepare($query);
        $stm->execute([
            ':idTheme' => $note->getTheme()->getId(),
            ':titre' => $note->getTitre(),
            ':importance' => $note->getImportance(),
            ':contenu' => $note->getContenu()
        ]);
    }

    public function findNoteByTitre($titre, $idTheme)
    {
        $query = "select * from notes WHERE titre = :titre and idTheme = :idTheme";
        $stm = $this->conn->prepare($query);
        $stm->execute([
            ':titre' => $titre,
            ':idTheme' => $idTheme
        ]);

        $res = $stm->fetch(PDO::FETCH_ASSOC);
        if ($res)
            return $res;

        return null;
    }

    public function getNotesByTheme($idTheme)
    {
        $query = "select * from notes where idTheme = :idTheme order by dateCreation DESC";
        $stm = $this->conn->prepare($query);
        $stm->execute([
            ':idTheme' => $idTheme
        ]);

        $notes = $stm->fetchAll(PDO::FETCH_ASSOC);
        if ($notes)
            return $notes;

        return null;
    }

    public function updateNote($note)
    {
        $query = "update notes 
                  set titre = :titre, importance = :importance, contenu = :contenu
                  where id = :id";
        $stm = $this->conn->prepare($query);
        $stm->execute([
            ':titre' => $note->getTitre(),
            ':importance' => $note->getImportance(),
            ':contenu' => $note->getContenu(),
            ':id' => $note->getId()
        ]);
    }

    public function deleteNote($idNote)
    {
        $query = "delete from notes where id = :id";
        $stm = $this->conn->prepare($query);
        $stm->execute([
            ':id' => $idNote
        ]);
    }

    public function findNoteById($idNote)
    {
        $query = "select * from notes where id = :id";
        $stm = $this->conn->prepare($query);
        $stm->execute([
            ':id' => $idNote
        ]);

        $note = $stm->fetch(PDO::FETCH_ASSOC);
        if ($note)
            return $note;

        return null;
    }

    public function getAllNotes($idUser)
    {
        $query = "
                    select n.*,t.titre as titreTheme
                    from
                    utilisateurs u
                    join themes t on u.id = t.idUtilisateur
                    join notes n on t.id = n.idTheme
                    where u.id = :idUser;
                ";
        $stm = $this->conn->prepare($query);
        $stm->execute([
            ':idUser' => $idUser
        ]);

        $notes = $stm->fetchAll(PDO::FETCH_ASSOC);
        if ($notes)
            return $notes;
        return null;
    }
}
