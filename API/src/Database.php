<?php

class Database
{
    public $host;
    public $dbname;
    public $user;
    private $password;
    public
    function __construct( string $host, string $user, string $password, string $dbname)
    {
        $this->host = $host;
        $this->dbname = $dbname;
        $this->user = $user;
        $this->password = $password;
    }
        
    public function getConnection(): PDO
    {
        $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->dbname;
        
        return new PDO($dsn, $this->user, $this->password); //da fixare
    }
}
