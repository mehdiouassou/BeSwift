<?php

class ContattiGateway
{
    private $conn;
    
    public function __construct(Database $database)
    {
        $this->conn = $database->getConnection();
    }
    
    public function getAll(): array
    {
        $sql = "SELECT *
                FROM contatti";
                
        $stmt = $this->conn->query($sql);
        
        $data = [];
        
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $data[] = $row;
        }
        
        return $data;
    }
    
    public function create(array $data): string
    {
        $sql = "INSERT INTO contatti (IDAnagrafica, Cognome, Nome, RagSoc, PIVA, CFisc, Indirizzo, Civico, CAP, Localita, Provincia, Nazione, NumeroTelefonico, Email)
                VALUES (:IDAnagrafica, :Cognome, :Nome, :RagSoc, :PIVA, :CFisc, :Indirizzo, :Civico, :CAP, :Localita, :Provincia, :Nazione, :NumeroTelefonico, :Email)";          
        
        $creationDate = null;

        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(":IDAnagrafica", $data["IDAnagrafica"] ?? null, PDO::PARAM_INT);
        $stmt->bindValue(":Cognome", $data["Cognome"] ?? null, PDO::PARAM_STR);
        $stmt->bindValue(":Nome", $data["Nome"] ?? null, PDO::PARAM_STR);
        $stmt->bindValue(":RagSoc", $data["RagSoc"] ?? null, PDO::PARAM_STR);
        $stmt->bindValue(":CFisc", $data["CFisc"] ?? null, PDO::PARAM_STR);
        $stmt->bindValue(":Indirizzo", $data["Indirizzo"] ?? null, PDO::PARAM_STR);
        $stmt->bindValue(":CAP", $data["CAP"] ?? null, PDO::PARAM_INT);
        $stmt->bindValue(":Localita", $data["Localita"] ?? null, PDO::PARAM_STR);
        $stmt->bindValue(":Provincia", $data["Provincia"] ?? null, PDO::PARAM_STR);
        $stmt->bindValue(":Nazione", $data["Nazione"] ?? null, PDO::PARAM_STR);
        $stmt->bindValue(":NumeroTelefonico", $data["NumeroTelefonico"] ?? null, PDO::PARAM_STR);
        $stmt->bindValue(":Email", $data["Email"] ?? null, PDO::PARAM_STR);
        
        $stmt->execute();
        
        return $this->conn->lastInsertId();
    }
    
    public function get(string $id)
    {
        $sql = "SELECT *
                FROM contatti
                WHERE IDAnagrafica = :ID";
                
        $stmt = $this->conn->prepare($sql);
        
        $stmt->bindValue(":ID", $id, PDO::PARAM_INT);
        
        $stmt->execute();
        
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        return $data;
    }
    
    public function update(array $current, array $new): int
    {
        $sql = "UPDATE contatti
                SET Cognome = :Cognome, Nome = :Nome, RagSoc = :RagSoc, CFisc = :CFisc, Indirizzo = :Indirizzo, CAP = :CAP, Localita = :Localita,
                Provincia = :Provincia, Nazione = :Nazione, NumeroTelefonico = :NumeroTelefonico, Email = :Email
                WHERE IDAnagrafica = :ID";
                
        $stmt = $this->conn->prepare($sql);

        $stmt->bindValue(":Cognome", $new["Cognome"] ?? $current["Cognome"], PDO::PARAM_STR);
        $stmt->bindValue(":Nome", $new["Nome"] ?? $current["Nome"], PDO::PARAM_STR);
        $stmt->bindValue(":RagSoc", $new["RagSoc"] ?? $current["RagSoc"], PDO::PARAM_STR);
        $stmt->bindValue(":CFisc", $new["CFisc"] ?? $current["CFisc"], PDO::PARAM_STR);
        $stmt->bindValue(":Indirizzo", $new["Indirizzo"] ?? $current["Indirizzo"], PDO::PARAM_STR);
        $stmt->bindValue(":CAP", $new["CAP"] ?? $current["CAP"], PDO::PARAM_INT);
        $stmt->bindValue(":Localita", $new["Localita"] ?? $current["Localita"], PDO::PARAM_STR);
        $stmt->bindValue(":Provincia", $new["Provincia"] ?? $current["Provincia"], PDO::PARAM_STR);
        $stmt->bindValue(":Nazione", $new["Nazione"] ?? $current["Nazione"], PDO::PARAM_STR);
        $stmt->bindValue(":NumeroTelefonico", $new["NumeroTelefonico"] ?? $current["NumeroTelefonico"], PDO::PARAM_STR);
        $stmt->bindValue(":Email", $new["Email"] ?? $current["Email"], PDO::PARAM_STR);

        $stmt->bindValue(":ID", $current["IDAnagrafica"], PDO::PARAM_INT);

        $stmt->execute();
        
        return $stmt->rowCount();
    }
    
    public function delete(string $id): int
    {
        $sql = "DELETE FROM contatti
                WHERE IDAnagrafica = :ID";
                
        $stmt = $this->conn->prepare($sql);
        
        $stmt->bindValue(":ID", $id, PDO::PARAM_INT);
        
        $stmt->execute();
        
        return $stmt->rowCount();
    }
}

