<?php

class UsersGateway implements Gateway
{
    private $conn;
    
    public function __construct(Database $database)
    {
        $this->conn = $database->getConnection();
    }
    
    public function getAll(): array
    {
        $sql = "SELECT ID, username
                FROM users";
                
        $stmt = $this->conn->query($sql);
        
        $data = [];
        
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $data[] = $row;
        }
        
        return $data;
    }
    
    public function create(array $data): string
    {
        $sql = "INSERT INTO users (username, password, email)
                VALUES (:username, :password, :email)";
                
        $stmt = $this->conn->prepare($sql);
        
        $stmt->bindValue(":username", $data["username"], PDO::PARAM_STR);
        $stmt->bindValue(":password", $data["password"],  PDO::PARAM_STR); //forse e' meglio PARAM_STR?
        $stmt->bindValue(":email", $data["email"],  PDO::PARAM_STR);
        
        $stmt->execute();
        
        return $this->conn->lastInsertId();
    }
    
    public function get(string $id) //: array | bool serve PHP 8+, dovrei crearmi un interfaccia  https://stackoverflow.com/questions/37033142/is-it-possible-to-specify-multiple-return-types-on-php-7/37033355#37033355
    {
        $sql = "SELECT ID, username
                FROM users
                WHERE ID = :ID";
                
        $stmt = $this->conn->prepare($sql);
        
        $stmt->bindValue(":ID", $id, PDO::PARAM_INT);
        
        $stmt->execute();
        
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        return $data;
    }
    
    public function update(array $current, array $new): int
    {
        $sql = "UPDATE users
                SET username = :username, password = :password, email = :email
                WHERE ID = :ID";
                
        $stmt = $this->conn->prepare($sql);
        
        $stmt->bindValue(":username", $new["title"], PDO::PARAM_STR);
        $stmt->bindValue(":password", $new["password"], PDO::PARAM_LOB);
        $stmt->bindValue(":email", $new["email"], PDO::PARAM_INT);
        
        $stmt->bindValue(":ID", $current["ID"], PDO::PARAM_INT);
        
        $stmt->execute();
        
        return $stmt->rowCount();
    }
    
    public function delete(string $id): int
    {
        $sql = "DELETE FROM users
                WHERE ID = :ID";
                
        $stmt = $this->conn->prepare($sql);
        
        $stmt->bindValue(":ID", $id, PDO::PARAM_INT);
        
        $stmt->execute();
        
        return $stmt->rowCount();
    }
}

