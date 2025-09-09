<?php 
namespace shop\classes;
class MySql{

    private $servername='localhost', $username='root', $password='', $dbname='online_shop';
    protected $conn;  
    
    public function __construct()
    {
     $this->conn=new \mysqli($this->servername,$this->username, $this->password, $this->dbname);


// Check connection
  //   if ($this->conn->connect_error) {
  // die("Connection failed: " . $this->conn->connect_error);
  //     }else{
  //   echo "Connected successfully";

  //     }
    }
}