<?php

class SediGateway
{
    private $conn;
    
    public function __construct(Database $database)
    {
        $this->conn = $database->getConnection();
    }
    
    public function getAll(): array
    {
        $sql = "SELECT *
                FROM sedi";
                
        $stmt = $this->conn->query($sql);
        
        $data = [];
        
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $data[] = $row;
        }
        
        return $data;
    }
    
    public function create(array $data): string
    {
        $sql = "INSERT INTO sedi (IDAnagrafica, Descrizione, Indirizzo, Civico, CAP, Localita, Provincia, Nazione)
                VALUES (:IDAnagrafica, :Descrizione, :Indirizzo, :Civico, :CAP, :Localita, :Provincia, :Nazione)";           
        

        $stmt = $this->conn->prepare($sql);

        $stmt->bindValue(":IDAnagrafica", $data["IDAnagrafica"] ?? null, PDO::PARAM_INT);
        $stmt->bindValue(":Descrizione", $data["Descrizione"] ?? null, PDO::PARAM_STR);
        $stmt->bindValue(":Indirizzo", $data["Indirizzo"] ?? null, PDO::PARAM_STR);
        $stmt->bindValue(":Civico", $data["Civico"] ?? null, PDO::PARAM_STR);
        $stmt->bindValue(":CAP", $data["CAP"] ?? null, PDO::PARAM_INT);
        $stmt->bindValue(":Localita", $data["Localita"] ?? null, PDO::PARAM_STR);
        $stmt->bindValue(":Provincia", $data["Provincia"] ?? null, PDO::PARAM_STR);
        $stmt->bindValue(":Nazione", $data["Nazione"] ?? null, PDO::PARAM_STR);
        
        $stmt->execute();
        
        return $this->conn->lastInsertId();
    }
    
    public function get(string $id)
    {
        $sql = "SELECT *
                FROM sedi
                WHERE IDSede = :ID";
                
        $stmt = $this->conn->prepare($sql);
        
        $stmt->bindValue(":ID", $id, PDO::PARAM_INT);
        
        $stmt->execute();
        
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        return $data;
    }
    
    public function update(array $current, array $new): int
    {
        $sql = "UPDATE sedi SET IDAnagrafica = :IDAnagrafica, Descrizione = :Descrizione, Indirizzo = :Indirizzo, Civico = :Civico, 
                CAP = :CAP, Localita = :Localita, Provincia = :Provincia, Nazione = :Nazione
                WHERE IDSede = :ID";
                
        $stmt = $this->conn->prepare($sql);

        $stmt->bindValue(":IDAnagrafica", $new["IDAnagrafica"] ?? $current["IDAnagrafica"], PDO::PARAM_INT);
        $stmt->bindValue(":Descrizione", $new["Descrizione"] ?? $current["Descrizione"], PDO::PARAM_STR);
        $stmt->bindValue(":Indirizzo", $new["Indirizzo"] ?? $current["Indirizzo"], PDO::PARAM_STR);
        $stmt->bindValue(":Civico", $new["Civico"] ?? $current["Civico"], PDO::PARAM_STR);
        $stmt->bindValue(":CAP", $new["CAP"] ?? $current["CAP"], PDO::PARAM_INT);
        $stmt->bindValue(":Localita", $new["Localita"] ?? $current["Localita"], PDO::PARAM_STR);
        $stmt->bindValue(":Provincia", $new["Provincia"] ?? $current["Provincia"], PDO::PARAM_STR);
        $stmt->bindValue(":Nazione", $new["Nazione"] ?? $current["Nazione"], PDO::PARAM_STR);

        $stmt->bindValue(":ID", $current["IDSede"], PDO::PARAM_INT);

        $stmt->execute();
        
        return $stmt->rowCount();
    }
    
    public function delete(string $id): int
    {
        $sql = "DELETE FROM sedi
                WHERE IDSede = :ID";
                
        $stmt = $this->conn->prepare($sql);
        
        $stmt->bindValue(":ID", $id, PDO::PARAM_INT);
        
        $stmt->execute();
        
        return $stmt->rowCount();
    }
}

