<?php
if(!defined('DB_SERVER')){
    require_once(__DIR__."/../initialize.php");
}
class DBConnection{

    private $host = DB_SERVER;
    private $username = DB_USERNAME;
    private $password = DB_PASSWORD;
    private $database = DB_NAME;
    
    public $conn;
    
    public function __construct(){

        if (!isset($this->conn)) {
            mysqli_report(MYSQLI_REPORT_OFF);
            $this->conn = @new mysqli($this->host, $this->username, $this->password, $this->database);
            
            if (!$this->conn || $this->conn->connect_error) {
                echo 'Cannot connect to database server: ' . ($this->conn ? $this->conn->connect_error : 'Unknown error');
                exit;
            }            
        }    
        
    }
    public function __destruct(){
        if (isset($this->conn) && $this->conn instanceof mysqli && !$this->conn->connect_errno) {
            $this->conn->close();
        }
    }
}
?>