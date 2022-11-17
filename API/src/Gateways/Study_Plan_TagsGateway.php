<?php

class Study_Plan_TagsGateway implements Gateway
{
    private $conn;
    
    public function __construct(Database $database)
    {
        $this->conn = $database->getConnection();
    }
    
    public function getAll(): array
    {
        $sql = "SELECT *
                FROM study_plan_tag";
                
        $stmt = $this->conn->query($sql);
        
        $data = [];
        
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $data[] = $row;
        }
        
        return $data;
    }
    
    public function create(array $data): string
    {
        $sql = "INSERT INTO study_plan_tag (study_planID, content)
                VALUES (:study_planID, :content)";
                
        $stmt = $this->conn->prepare($sql);
        
        $stmt->bindValue(":study_planID", $data["study_planID"], PDO::PARAM_STR);
        $stmt->bindValue(":content", $data["content"], PDO::PARAM_STR);
        
        $stmt->execute();
        
        return $data["study_planID"];
    }
    
    public function getWithContent(string $id, string $content) 
    {
        $sql = "SELECT *
                FROM study_plan_tag
                WHERE study_planID = :study_planID AND content = :content";
                
        $stmt = $this->conn->prepare($sql);
        
        $stmt->bindValue(":study_planID", $id, PDO::PARAM_INT);
        $stmt->bindValue(":content", $content, PDO::PARAM_INT);
        
        $stmt->execute();
        
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        return $data;
    }
    
    public function get(string $id) 
    {
        $sql = "SELECT *
                FROM study_plan_tag
                WHERE study_planID = :study_planID";
                
        $stmt = $this->conn->prepare($sql);
        
        $stmt->bindValue(":study_planID", $id, PDO::PARAM_INT);
        
        $stmt->execute();
        
        $data = [];
        
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $data[] = $row;
        }
        
        return $data;
    }

    public function update(array $current, array $new): int
    {
        $sql = "UPDATE study_plan_tag
                SET study_planID = :study_planID, content = :content
                WHERE study_planID = :oldStudy_planID AND oldContent = :oldContent";
                
        $stmt = $this->conn->prepare($sql);
        
        $stmt->bindValue(":study_planID", $new["study_planID"], PDO::PARAM_STR);
        $stmt->bindValue(":content", $new["content"], PDO::PARAM_STR);
        
        $stmt->bindValue(":oldContent", $current["study_planID"], PDO::PARAM_INT);
        $stmt->bindValue(":oldStudy_planID", $current["content"], PDO::PARAM_INT);
        
        $stmt->execute();
        
        return $stmt->rowCount();
    }
    
    public function deleteWithContent(string $id, string $content): int
    {
        $sql = "DELETE FROM study_plan_tag
                WHERE study_planID = :study_planID AND content = :content";
                
        $stmt = $this->conn->prepare($sql);
        
        $stmt->bindValue(":study_planID", $id, PDO::PARAM_INT);
        $stmt->bindValue(":content", $content, PDO::PARAM_INT);
        
        $stmt->execute();
        
        return $stmt->rowCount();
    }
 
    public function delete(string $id): int
    {
        $sql = "DELETE FROM study_plan_tag
                WHERE study_planID = :study_planID";
                
        $stmt = $this->conn->prepare($sql);
        
        $stmt->bindValue(":study_planID", $id, PDO::PARAM_INT);
        
        $stmt->execute();
        
        return $stmt->rowCount();
    }
    
}

