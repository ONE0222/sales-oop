<?php
class Database{
    private $server_name="localhost";
    private $username="root";
    private $password="root"; //no password for Windows
    private $db_name="sales_oop";
    protected $conn;

    public function __construct()
    {
        $this->conn=new mysqli(hostname:$this->server_name, username:$this->username, password:$this->password, database:$this->db_name);

        if($this->conn->connect_error){
            die("Unable to connect to database: ".$this->conn->connect_error);
        }
    }
}
?>