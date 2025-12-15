<?php

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'db_medwell');

class Database{
    public $mysqli;
    public $query;
    public $table;

    function __construct()
    {
        $this->mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if($this->mysqli->connect_errno){
            echo "GAGAL : " . $this->mysqli->connect_error;
        }
    } 
    
    // function table($table){
    //     $this->query = "SELECT * FROM $table";
    //     // echo $this->query;
    //     return $this;
    // }

    // function get(){
    //     $result = $this->mysqli->query($this->query);
    //     return $result->fetch_all(MYSQLI_ASSOC);
    // }

    function table($table){
        $this->table = $table; 
        return $this;
    }
    function get(){
        $sql = "SELECT * FROM $this->table";
        $result = $this->mysqli->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }


    function find($id){
        $sql = "SELECT * FROM $this->table WHERE id = $id";
        $result = $this->mysqli->query($sql);
        return $result->fetch_assoc();
    }

    // function insert($arr = array()){
    //     echo $this->query;
    //     $this->query = str_replace('SELECT * FROM', 'INSERT INTO', $this->query);
    //     $cols = '';
    //     $vals = '';

    //     foreach($arr as $key => $value){
    //         $cols .= $key . ", ";
    //         $vals .= "'" .$value . "', ";

    //         $this->query .= " (". substr($cols,0,-2,). ") VALUES (".  substr($vals,0,-2,) . ")";
    //         $q = $this->mysqli->prepare($this->query) or die($this->mysqli->error);

    //         if($q->execute()){
    //             return true;
    //         }
    //     }
    // }

    function insert($arr = []){
    $columns = [];
    $values  = [];

    foreach($arr as $key => $value){
        $columns[] = $key;
        $values[]  = "'" . $this->mysqli->real_escape_string($value) . "'";
    }

    $cols = implode(", ", $columns);
    $vals = implode(", ", $values);

    $this->query = str_replace(
        "SELECT * FROM",
        "INSERT INTO",
        $this->query
    );

    $this->query .= " ($cols) VALUES ($vals)";

    $q = $this->mysqli->query($this->query);
    return $q ? true : false;
}

 function update($id, $data){
        $set = [];
        foreach($data as $key => $value){
            $value = $this->mysqli->real_escape_string($value);
            $set[] = "$key = '$value'";
        }

        $set = implode(", ", $set);
        $sql = "UPDATE $this->table SET $set WHERE id = $id";
        return $this->mysqli->query($sql);
    }
    // function delete($id){
    //     $this->query = str_replace('SELECT * FROM', 'DELETE FROM', $this->query);
    //     $this->query .= " WHERE id ". $id;
    //     $q = $this->mysqli->prepare($this->query) or die($this->mysqli->error);
    //     $q->execute();
    // }

    function delete($id){
    $id = (int)$id; 
    $sql = "DELETE FROM $this->table WHERE id = $id";
    return $this->mysqli->query($sql);
}

}

// $db = new Database();
// $db->table('pendaftaran');