<?php
    
    class connection{

        //create private variables to store db details
        //private = can only be accessed indise this class
        private $server;
        private $user;
        private $password;
        private $database;

        //create constructor automaticly executed when an object is created
        //recive connection as parameters
        public function __construct($server, $user, $password, $database){
            //assign recived values to class variables
            $this->server = $server;
            $this->user = $user;
            $this->password = $password;
            $this->database = $database;
            
        }    

        //establish connection to the database
        public function Conn(){

            //create a new mysqli object using stored db details
            $conn = new mysqli($this->server, $this->user, $this->password, $this->database);
            
            $result = ($conn)?null:$conn;
            return ($result); 

            //check connection
            if($conn->connect_error){
                //display connection error mssg and stop execution
                die("connection failed: . $conn->connect_error");
            }
            
            return $conn;
        } 
        
    }
?>