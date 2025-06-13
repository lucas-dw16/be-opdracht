<?php

class SneakersModel{
    private $db;
    public function __construct()
    {
        $this->db = new Database();
    }

    public function GetAllSneakers() {
        $sql = 'SELECT 
                 SN.Id
                ,SN.Merk
                ,SN.Type
                ,SN.Model
                ,SN.Prijs


                FROM Sneakers as SN';
                
                $this->db->query($sql);

                return $this->db->resultSet();
    }


    
    public function deleteSneaker(int $Id) {
        $sql = "DELETE FROM Sneakers WHERE Id = $Id;";

        $this->db->query($sql);
        return $this->db->execute();
    }
     public function SneakerCreate($data)
    {
        $sql = "INSERT INTO Sneakers (Merk, Model, Type, Prijs)
                VALUES (:merk, :model, :type, :prijs)";

        $this->db->query($sql);
        $this->db->bind(':merk', $data['Merk'], PDO::PARAM_STR);
        $this->db->bind(':model', $data['Model'], PDO::PARAM_STR);
        $this->db->bind(':type', $data['Type'], PDO::PARAM_STR);
        $this->db->bind(':prijs', $data['Prijs'], PDO::PARAM_STR);
        return $this->db->execute();
    }

}