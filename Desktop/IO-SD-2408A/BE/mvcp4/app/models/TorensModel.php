<?php

class TorensModel
{
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }

   
    public function getAllTorens()
    {
        $sql = 'SELECT TRNS.Id,
                       TRNS.Naam,
                       TRNS.Locatie,
                       TRNS.Hoogte,
                       TRNS.AantalVerdiepingen,
                       TRNS.JaarVoltooid
                FROM Torens as TRNS
                ORDER BY TRNS.AantalVerdiepingen DESC
                LIMIT 5';

        $this->db->query($sql);
        return $this->db->resultSet();
    }

    public function delete($Id)
    {
        $sql = "DELETE FROM Torens WHERE Id = :Id";
        $this->db->query($sql);
        $this->db->bind(':Id', (int)$Id, PDO::PARAM_INT);
        return $this->db->execute();
    }

 
    public function create($data)
    {
        $sql = "INSERT INTO Torens (Naam, Locatie, Hoogte, AantalVerdiepingen, JaarVoltooid)
                VALUES (:naam, :locatie, :hoogte, :aantalverdiepingen, :jaarvoltooid)";

        $this->db->query($sql);
        $this->db->bind(':naam', $data['naam'], PDO::PARAM_STR);
        $this->db->bind(':locatie', $data['locatie'], PDO::PARAM_STR);
        $this->db->bind(':hoogte', (int)$data['hoogte'], PDO::PARAM_INT);
        $this->db->bind(':aantalverdiepingen', (int)$data['aantalverdiepingen'], PDO::PARAM_INT);
        $this->db->bind(':jaarvoltooid', (int)$data['jaarvoltooid'], PDO::PARAM_INT);

        return $this->db->execute();
    }

    
    public function getTorenById($Id)
    {
        $sql = 'SELECT TRNS.Id,
                       TRNS.Naam,
                       TRNS.Locatie,
                       TRNS.Hoogte,
                       TRNS.AantalVerdiepingen,
                       TRNS.JaarVoltooid
                FROM Torens as TRNS
                WHERE TRNS.Id = :id';

        $this->db->query($sql);
        $this->db->bind(':id', (int)$Id, PDO::PARAM_INT);
        return $this->db->single();
    }

   
    public function updateTorenById($post)
    {
        $sql = "UPDATE Torens
                SET Naam = :naam,
                    Locatie = :locatie,
                    Hoogte = :hoogte,
                    AantalVerdiepingen = :aantalverdiepingen,
                    JaarVoltooid = :jaarvoltooid
                WHERE Id = :id";

        $this->db->query($sql);
        $this->db->bind(':naam', $post['naam'], PDO::PARAM_STR);
        $this->db->bind(':locatie', $post['locatie'], PDO::PARAM_STR);
        $this->db->bind(':hoogte', (int)$post['hoogte'], PDO::PARAM_INT);
        $this->db->bind(':aantalverdiepingen', (int)$post['aantalverdiepingen'], PDO::PARAM_INT);
        $this->db->bind(':jaarvoltooid', (int)$post['jaarvoltooid'], PDO::PARAM_INT);
        $this->db->bind(':id', (int)$post['id'], PDO::PARAM_INT);

        return $this->db->execute();
    }
}
