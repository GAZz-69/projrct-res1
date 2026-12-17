<?php
//db connection class file
include_once ('db_conn.php');

class Main{
    //conn object variable
    private $connObj;
    //actual connection variable
    private $dbresult;

    //db credentials as parameters
    public function __construct($server, $user, $password, $database){
        $this->connObj = new Connection("localhost", "root", "", "db_testsystem");
        // $this->connObj = new Connection(
        //     $server, 
        //     $user, 
        //     $password, 
        //     $database
        //     );
        // $this->dbresult = $this->connObj->Conn();

        $this->connObj = $this->connObj->Conn();
        return ($this->dbresult);

    }
}
?>