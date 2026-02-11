<?php
namespace App;

class TaskController
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function getAllTasks()
    {
        $query = "SELECT * FROM tasks";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    public function getTask($id)
    {
        $query = "SELECT * FROM tasks WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function addTask($libelle)
    {
        $query = "INSERT INTO tasks (libelle) VALUES (:libelle)";
        $stmt = $this->db->prepare($query);
        $stmt->execute([
            ':libelle' => $libelle
        ]);
        return $this->db->lastInsertId();
    }
    public function updateTask($id, $etat)
    {
        try {
            $query = "UPDATE tasks SET etat = :etat WHERE id = :id";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([
            ':id' => $id,
            ':etat' => $etat
        ]);
        } catch (\Throwable $th) {
            throw $th;
        }
    }
    public function deleteTask($id)
    {
        $query = "DELETE FROM tasks WHERE id = :id";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([':id' => $id]);
    }
}
