<?php
include_once "./Models/Database.php";
class Product{
    private $db;
    function __construct()
    {
        $this->db = new Database;
    }
    function getNew(){
        return $this->db->query("SELECT * FROM products ORDER BY id DESC LIMIT 20");
    }
    function getById($id){
        return $this->db->queryOne("SELECT * FROM products WHERE id=$id");
    }
    function getAll($keyword,$sort,$category_id){
        $sql = "SELECT * FROM products WHERE name LIKE '%$keyword%' ";
        if($category_id != 'null'){
            $sql .= " AND category_id=$category_id";
        }
        if($sort != 'null'){
            $column= explode('-',$sort)[0];
            $type= explode('-',$sort)[1];
            $sql .= " ORDER BY $column $type ";
        }
        return $this->db->query($sql);
    }

}