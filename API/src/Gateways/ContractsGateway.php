<?php

class ContractsGateway
{
    private $conn;
    
    public function __construct(Database $database)
    {
        $this->conn = $database->getConnection();
    }
    
    public function getAll(): array
    {
        $sql = "SELECT *
                FROM contracts";
                
        $stmt = $this->conn->query($sql);
        
        $data = [];
        
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $data[] = $row;
        }
        
        return $data;
    }
    
    public function create(array $data): string
    {
        $sql = "INSERT INTO contracts (content, creation_date, expiration_date, userID)
                VALUES (:content, IFNULL(FROM_UNIXTIME(:creation_date), DEFAULT(creation_date)), FROM_UNIXTIME(:expiration_date), :userID)";           
        
        $creationDate = null;

        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(":content", $data["content"] ?? null, PDO::PARAM_STR);
        if (isset($data["creation_date"])) { $creationDate = strtotime($data["creation_date"]);  }
        $stmt->bindValue(":creation_date", $creationDate,  PDO::PARAM_INT);
        $stmt->bindValue(":expiration_date", strtotime($data["expiration_date"]),  PDO::PARAM_INT);
        $stmt->bindValue(":userID", $data["userID"] ?? null,  PDO::PARAM_INT);
        
        $stmt->execute();
        
        return $this->conn->lastInsertId();
    }
    
    public function get(string $id) //: array | bool serve PHP 8+, dovrei crearmi un interfaccia  https://stackoverflow.com/questions/37033142/is-it-possible-to-specify-multiple-return-types-on-php-7/37033355#37033355
    {
        $sql = "SELECT *
                FROM contracts
                WHERE ID = :ID";
                
        $stmt = $this->conn->prepare($sql);
        
        $stmt->bindValue(":ID", $id, PDO::PARAM_INT);
        
        $stmt->execute();
        
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        return $data;
    }
    
    public function update(array $current, array $new): int
    {
        $sql = "UPDATE contracts
                SET content = :content, expiration_date = FROM_UNIXTIME(:expiration_date)
                WHERE ID = :ID";
                
        $stmt = $this->conn->prepare($sql);

        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(":content", $new["content"] ?? null, PDO::PARAM_STR);
        $stmt->bindValue(":expiration_date", strtotime($new["expiration_date"]),  PDO::PARAM_INT);
        
        $stmt->bindValue(":ID", $current["ID"], PDO::PARAM_INT);

        echo strtotime($new["expiration_date"]);
        $stmt->execute();
        
        return $stmt->rowCount();
    }
    
    public function delete(string $id): int
    {
        $sql = "DELETE FROM contracts
                WHERE ID = :ID";
                
        $stmt = $this->conn->prepare($sql);
        
        $stmt->bindValue(":ID", $id, PDO::PARAM_INT);
        
        $stmt->execute();
        
        return $stmt->rowCount();
    }
}

