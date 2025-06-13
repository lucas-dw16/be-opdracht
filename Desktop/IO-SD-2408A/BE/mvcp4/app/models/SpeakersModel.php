<?php

class SpeakersModel
{
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    /**
     * Deze methode haalt alle smartphone records op uit de database
     */
    public function getAllSpeakers()
    {
        $sql = 'SELECT  SPKR.Id
                       ,SPKR.Naam
                       ,SPKR.Batterijduur
                       ,SPKR.Waterbestendigheid
                       ,SPKR.Connectiviteit
                                                                                     

                FROM Speakers as SPKR
                
                ORDER BY SPKR.Batterijduur ASC
                
                LIMIT 5';


        $this->db->query($sql);

        return $this->db->resultSet();
    }

    public function delete($Id)
    {
        // De delete query
        $sql = "DELETE 
                FROM Speakers 
                WHERE Id = :Id";
        
        // De query uitvoeren
        $this->db->query($sql);

        // De parameter binden
        $this->db->bind(':Id', $Id, PDO::PARAM_INT);

        // De query uitvoeren
        return $this->db->execute();
    }

    public function create($data)
    {
        $sql = "INSERT INTO speaker (Naam, Batterijduur, Waterbestendigheid, Connectiviteit)
                VALUES (:naam, :batterijduur, :waterbestendigheid, :connectiviteit)";

        $this->db->query($sql);
        $this->db->bind(':naam', $data['naam'], PDO::PARAM_STR);
        $this->db->bind(':batterijduur', $data['batterijduur'], PDO::PARAM_INT);
        $this->db->bind(':waterbestendigheid', $data['waterbestendigheid'], PDO::PARAM_STR);
        $this->db->bind(':connectiviteit', $data['connectiviteit'], PDO::PARAM_STR);
       

        return $this->db->execute();
    }

    public function getSpeakerById($Id)
    {
        $sql = 'SELECT  SPKR.Id
                       ,SPKR.Naam
                       ,SPKR.Batterijduur
                       ,SPKR.Waterbestendigheid
                       ,SPKR.Connectiviteit
                       

                FROM Speaker as SPKR
                    
                WHERE SPKR.Id = :id';

        // Maak je query op orde voor PDO        
        $this->db->query($sql);

        // Koppel de waarde die binnenkomt $Id aan de placeholder :id
        $this->db->bind(':id', $Id, PDO::PARAM_INT);

        // Vraag precies één record op
        return $this->db->single();
    }



    public function updateSpeakerById($post)
    {
        $sql = "UPDATE speaker
                SET    Naam = :naam,
                       Batterijduur = :batterijduur,
                       Waterbestendigheid = :waterbestendigheid,
                       Connectiviteit = :connectiviteit
                       WHERE  Id = :id";

        $this->db->query($sql);

        $this->db->bind(':naam', $post['naam'], PDO::PARAM_STR);
        $this->db->bind(':batterijduur', $post['batterijduur'], PDO::PARAM_INT);
        $this->db->bind(':waterbestendigheid', $post['waterbestendigheid'], PDO::PARAM_STR);
        $this->db->bind(':connectiviteit', $post['connectiviteit'], PDO::PARAM_STR);
        $this->db->bind(':id', $post['id'], PDO::PARAM_INT);

        return $this->db->execute();
    }
}









