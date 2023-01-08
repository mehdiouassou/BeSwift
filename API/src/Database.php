<?php

class Database
{
    private $host;
    private $dbname;
    private $user;
    private $password;

    function __construct( string $host, string $user, string $password, string $dbname)
    {
        $this->$host = $host;
        $this->$dbname = $dbname;
        $this->$user = $user;
        $this->$password = $password;
    }
        
    public function getConnection(): PDO
    {
        $dsn = "mysql:host=localhost;dbname=terranova_db";
        
        return new PDO($dsn, "YOUR_DB_USER", 'YOUR_DB_PASSWORD'); //da fixare
    }
}
