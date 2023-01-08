<?php

class ContrattiGateway
{
    private $conn;
    
    public function __construct(Database $database)
    {
        $this->conn = $database->getConnection();
    }
    
    public function getAll(): array
    {
        $sql = "SELECT *
                FROM contratti";
                
        $stmt = $this->conn->query($sql);
        
        $data = [];
        
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $data[] = $row;
        }
        
        return $data;
    }
    
    public function create(array $data): string
    {
        $sql = "INSERT INTO contratti (IDSede, DataRichiestaServizio, DataInizioValidita, DataFineValidita, DescrizioneOfferta, Utility, StatoContratto,
                TipoPagamento, PotenzaImp, PotDisp, EnergiaAnno, GasAnno, UsoCotturaCibi, ProduzioneAcquaCaldaSanitaria, RiscaldamentoIndividuale, UsoCommerciale)
                VALUES (:IDSede, FROM_UNIXTIME(:DataRichiestaServizio), FROM_UNIXTIME(:DataInizioValidita), FROM_UNIXTIME(:DataFineValidita),
                :DescrizioneOfferta, :Utility, :StatoContratto, :TipoPagamento, :PotenzaImp, :PotDisp, :EnergiaAnno, :GasAnno, :UsoCotturaCibi,
                :ProduzioneAcquaCaldaSanitaria, :RiscaldamentoIndividuale, :UsoCommerciale)";           
        
        $DataRichiestaServizio = null;
        $DataInizioValidita = null;
        $DataFineValidita = null;


        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(":IDSede", $data["IDSede"] ?? null, PDO::PARAM_INT);

        if (isset($data["DataRichiestaServizio"])) { $DataRichiestaServizio = strtotime($data["DataRichiestaServizio"]);  }
        $stmt->bindValue(":DataRichiestaServizio", $DataRichiestaServizio,  PDO::PARAM_INT);

        if (isset($data["DataInizioValidita"])) { $DataInizioValidita = strtotime($data["DataInizioValidita"]);  }
        $stmt->bindValue(":DataInizioValidita", $DataInizioValidita,  PDO::PARAM_INT);

        if (isset($data["DataFineValidita"])) { $DataFineValidita = strtotime($data["DataFineValidita"]);  }
        $stmt->bindValue(":DataFineValidita", $DataFineValidita,  PDO::PARAM_INT);
        

        $stmt->bindValue(":DescrizioneOfferta", $data["DescrizioneOfferta"],  PDO::PARAM_STR);
        $stmt->bindValue(":Utility", $data["Utility"],  PDO::PARAM_STR);
        $stmt->bindValue(":StatoContratto", $data["StatoContratto"],  PDO::PARAM_STR);
        $stmt->bindValue(":TipoPagamento", $data["TipoPagamento"],  PDO::PARAM_STR);
        $stmt->bindValue(":PotenzaImp", $data["PotenzaImp"],  PDO::PARAM_STR);
        $stmt->bindValue(":PotDisp", $data["PotDisp"],  PDO::PARAM_STR);
        $stmt->bindValue(":EnergiaAnno", $data["EnergiaAnno"],  PDO::PARAM_STR);
        $stmt->bindValue(":GasAnno", $data["GasAnno"],  PDO::PARAM_STR);
        $stmt->bindValue(":UsoCotturaCibi", $data["UsoCotturaCibi"],  PDO::PARAM_STR);
        $stmt->bindValue(":ProduzioneAcquaCaldaSanitaria", $data["ProduzioneAcquaCaldaSanitaria"],  PDO::PARAM_STR);
        $stmt->bindValue(":RiscaldamentoIndividuale", $data["RiscaldamentoIndividuale"],  PDO::PARAM_STR);
        $stmt->bindValue(":UsoCommerciale", $data["UsoCommerciale"],  PDO::PARAM_STR);
        
        $stmt->execute();
        
        return $this->conn->lastInsertId();
    }
    
    public function get(string $id)
    {
        $sql = "SELECT *
                FROM contratti
                WHERE IDRigaContratto = :ID";
                
        $stmt = $this->conn->prepare($sql);
        
        $stmt->bindValue(":ID", $id, PDO::PARAM_INT);
        
        $stmt->execute();
        
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        return $data;
    }
    
    public function update(array $current, array $new): int
    {
        $sql = "UPDATE contratti
                SET IDSede = :IDSede, DataRichiestaServizio = FROM_UNIXTIME(:DataRichiestaServizio), DataInizioValidita = FROM_UNIXTIME(:DataInizioValidita), DataFineValidita = FROM_UNIXTIME(:DataFineValidita),
                DescrizioneOfferta = :DescrizioneOfferta, Utility = :Utility, StatoContratto = :StatoContratto, TipoPagamento = :TipoPagamento, PotenzaImp = :PotenzaImp,
                PotDisp = :PotDisp, EnergiaAnno = :EnergiaAnno, GasAnno = :GasAnno, UsoCotturaCibi = :UsoCotturaCibi, ProduzioneAcquaCaldaSanitaria = :ProduzioneAcquaCaldaSanitaria,
                RiscaldamentoIndividuale = :RiscaldamentoIndividuale, UsoCommerciale = :UsoCommerciale
                WHERE IDRigaContratto = :ID";
                

        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(":IDSede", $new["IDSede"] ??  $current["IDSede"],  PDO::PARAM_INT);
        
        $stmt->bindValue(":DataRichiestaServizio", strtotime($new["DataRichiestaServizio"] ?? $current["DataRichiestaServizio"]),  PDO::PARAM_INT);
        $stmt->bindValue(":DataInizioValidita", strtotime($new["DataInizioValidita"] ?? $current["DataInizioValidita"] ),  PDO::PARAM_INT);
        $stmt->bindValue(":DataFineValidita", strtotime($new["DataFineValidita"] ?? $current["DataFineValidita"]),  PDO::PARAM_INT);

        $stmt->bindValue(":DescrizioneOfferta", $new["DescrizioneOfferta"] ??  $current["DescrizioneOfferta"],  PDO::PARAM_STR);
        $stmt->bindValue(":Utility", $new["Utility"] ??  $current["Utility"],  PDO::PARAM_STR);
        $stmt->bindValue(":StatoContratto", $new["StatoContratto"] ??  $current["StatoContratto"],  PDO::PARAM_STR);
        $stmt->bindValue(":TipoPagamento", $new["TipoPagamento"] ??  $current["TipoPagamento"],  PDO::PARAM_STR);
        $stmt->bindValue(":PotenzaImp", $new["PotenzaImp"] ??  $current["PotenzaImp"],  PDO::PARAM_STR);
        $stmt->bindValue(":PotDisp", $new["PotDisp"] ??  $current["PotDisp"],  PDO::PARAM_STR);
        $stmt->bindValue(":EnergiaAnno", $new["EnergiaAnno"] ??  $current["EnergiaAnno"],  PDO::PARAM_STR);
        $stmt->bindValue(":GasAnno", $new["GasAnno"] ??  $current["GasAnno"],  PDO::PARAM_STR);
        $stmt->bindValue(":UsoCotturaCibi", $new["UsoCotturaCibi"] ??  $current["UsoCotturaCibi"],  PDO::PARAM_STR);
        $stmt->bindValue(":ProduzioneAcquaCaldaSanitaria", $new["ProduzioneAcquaCaldaSanitaria"] ??  $current["ProduzioneAcquaCaldaSanitaria"],  PDO::PARAM_STR);
        $stmt->bindValue(":RiscaldamentoIndividuale", $new["RiscaldamentoIndividuale"] ??  $current["RiscaldamentoIndividuale"],  PDO::PARAM_STR);
        $stmt->bindValue(":UsoCommerciale", $new["UsoCommerciale"] ??  $current["UsoCommerciale"],  PDO::PARAM_STR);
        
        $stmt->bindValue(":ID", $current["IDRigaContratto"], PDO::PARAM_INT);

        $stmt->execute();
        
        return $stmt->rowCount();
    }
    
    public function delete(string $id): int
    {
        $sql = "DELETE FROM contratti
                WHERE IDRigaContratto = :ID";
                
        $stmt = $this->conn->prepare($sql);
        
        $stmt->bindValue(":ID", $id, PDO::PARAM_INT);
        
        $stmt->execute();
        
        return $stmt->rowCount();
    }
}

