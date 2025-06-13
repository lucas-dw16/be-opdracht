<?php

class UfcModel
{
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    /**
     * Deze methode haalt de top 5 UFC-vechters op gesorteerd op RanglijstNummer
     */
    public function getAllUfc()
    {
        $sql = 'SELECT UFCS.Id,
                       UFCS.Naam,
                       UFCS.RanglijstNummer,
                       UFCS.Lengte,
                       UFCS.Gewicht,
                       UFCS.Leeftijd,
                       UFCS.WinstDoorKnockout,
                       UFCS.IsActief,
                       UFCS.Opmerking,
                       UFCS.DatumAangemaakt,
                       UFCS.DatumGewijzigd
                FROM Ufc as UFCS
                ORDER BY UFCS.RanglijstNummer ASC
                LIMIT 5';

        $this->db->query($sql);
        return $this->db->resultSet();
    }

    public function delete($Id)
    {
        $sql = "DELETE 
                FROM Ufc 
                WHERE Id = :Id";

        $this->db->query($sql);
        $this->db->bind(':Id', $Id, PDO::PARAM_INT);

        return $this->db->execute();
    }

    public function create($data)
    {
        $sql = "INSERT INTO Ufc (Naam, RanglijstNummer, Lengte, Gewicht, Leeftijd, WinstDoorKnockout)
                VALUES (:naam, :ranglijstnummer, :lengte, :gewicht, :leeftijd, :winstdoorknockout)";

        $this->db->query($sql);
        $this->db->bind(':naam', $data['naam'], PDO::PARAM_STR);
        $this->db->bind(':ranglijstnummer', $data['ranglijstnummer'], PDO::PARAM_INT);
        $this->db->bind(':lengte', $data['lengte'], PDO::PARAM_STR);
        $this->db->bind(':gewicht', $data['gewicht'], PDO::PARAM_STR);
        $this->db->bind(':leeftijd', $data['leeftijd'], PDO::PARAM_INT);
        $this->db->bind(':winstdoorknockout', $data['winstdoorknockout'], PDO::PARAM_INT);

        return $this->db->execute();
    }

    public function getUfById($Id)
    {
        $sql = 'SELECT UFCS.Id,
                       UFCS.Naam,
                       UFCS.RanglijstNummer,
                       UFCS.Lengte,
                       UFCS.Gewicht,
                       UFCS.Leeftijd,
                       UFCS.WinstDoorKnockout
                FROM Ufc as UFCS
                WHERE UFCS.Id = :id';

        $this->db->query($sql);
        $this->db->bind(':id', $Id, PDO::PARAM_INT);

        return $this->db->single();
    }

    public function updateUfById($post)
    {
        $sql = "UPDATE Ufc
                SET Naam = :naam,
                    RanglijstNummer = :ranglijstnummer,
                    Lengte = :lengte,
                    Gewicht = :gewicht,
                    Leeftijd = :leeftijd,
                    WinstDoorKnockout = :winstdoorknockout
                WHERE Id = :id";

        $this->db->query($sql);
        $this->db->bind(':naam', $post['naam'], PDO::PARAM_STR);
        $this->db->bind(':ranglijstnummer', $post['ranglijstnummer'], PDO::PARAM_INT);
        $this->db->bind(':lengte', $post['lengte'], PDO::PARAM_STR);
        $this->db->bind(':gewicht', $post['gewicht'], PDO::PARAM_STR);
        $this->db->bind(':leeftijd', $post['leeftijd'], PDO::PARAM_INT);
        $this->db->bind(':winstdoorknockout', $post['winstdoorknockout'], PDO::PARAM_INT);
        $this->db->bind(':id', $post['id'], PDO::PARAM_INT);

        return $this->db->execute();
    }
}
