<?php

class Study_PlansGateway implements Gateway
{
    private $conn;
    
    public function __construct(Database $database)
    {
        $this->conn = $database->getConnection();
    }
    
    public function getAll(): array
    {
        $sql = "SELECT *
                FROM study_plan";
                
        $stmt = $this->conn->query($sql);
        
        $data = [];
        
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $data[] = $row;
        }
        
        return $data;
    }
    
    public function create(array $data): string
    {
        $sql = "INSERT INTO study_plan (title, content, authorID)
                VALUES (:title, :content, :authorID)";
                
        $stmt = $this->conn->prepare($sql);
        
        $stmt->bindValue(":title", $data["title"], PDO::PARAM_STR);
        $stmt->bindValue(":content", $data["content"], PDO::PARAM_LOB); //forse e' meglio PARAM_STR?
        $stmt->bindValue(":authorID", $data["authorID"], PDO::PARAM_INT);
        
        $stmt->execute();
        
        return $this->conn->lastInsertId();
    }
    
    public function get(string $id) //: array | bool serve PHP 8+, dovrei crearmi un interfaccia  https://stackoverflow.com/questions/37033142/is-it-possible-to-specify-multiple-return-types-on-php-7/37033355#37033355
    {
        $sql = "SELECT *
                FROM study_plan
                WHERE ID = :ID";
                
        $stmt = $this->conn->prepare($sql);
        
        $stmt->bindValue(":ID", $id, PDO::PARAM_INT);
        
        $stmt->execute();
        
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        return $data;
    }
    
    public function update(array $current, array $new): int
    {
        $sql = "UPDATE study_plan
                SET title = :title, content = :content, authorID = :authorID
                WHERE ID = :ID";
                
        $stmt = $this->conn->prepare($sql);
        
        $stmt->bindValue(":title", $new["title"], PDO::PARAM_STR);
        $stmt->bindValue(":content", $new["content"], PDO::PARAM_LOB); //forse e' meglio PARAM_STR?
        $stmt->bindValue(":authorID", $new["authorID"], PDO::PARAM_INT);
        
        $stmt->bindValue(":ID", $current["ID"], PDO::PARAM_INT);
        
        $stmt->execute();
        
        return $stmt->rowCount();
    }
    
    public function delete(string $id): int
    {
        $sql = "DELETE FROM study_plan
                WHERE ID = :ID";
                
        $stmt = $this->conn->prepare($sql);
        
        $stmt->bindValue(":ID", $id, PDO::PARAM_INT);
        
        $stmt->execute();
        
        return $stmt->rowCount();
    }
}

