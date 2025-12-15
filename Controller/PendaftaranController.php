<?php

require_once __DIR__ .  '/../db/database.php';

class PendaftaranController{
    public $db;

    function __construct()
    {
        $this->db = new Database();
    }

    function getAlldata(){
       return $this->db->table('pendaftaran')->get();
    }

    function addPendaftaran($data){
        return $this->db->table('pendaftaran')->insert($data);
    }

     function getById($id){
        return $this->db->table('pendaftaran')->find($id);
    }

    function store($data){
        return $this->db->table('pendaftaran')->insert($data);
    }

    function update($id, $data){
        return $this->db->table('pendaftaran')->update($id, $data);
    }

    function deletePendaftaran($id){
        return $this->db->table('pendaftaran')->delete($id);
    }
}