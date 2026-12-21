<?php 

session_start();
date_default_timezone_set("Asia/Taipei");


class DB{
    protected $dsn="mysql:host=localhost;charset=utf8;dbname=db11";
    protected $pdo;
    protected $table;

    function __construct($table)
    {
        $this->table=$table;
        $this->pdo=new PDO($this->dsn,'root','');

    }

    function all(...$arg){
        $sql="SELECT * FROM $this->table ";


        return $this->pdo->query($sql)->fetchAll();
    }

    function find(...$arg){
        $sql="SELECT * FROM $this->table ";


        return $this->pdo->query($sql)->fetch();
    }

    function save($array){
        if(isset($array['id'])){
            //update
            $sql="UPDATE $this->table SET ";

            
        }else{
            //insert
            $sql="INSERT INTO $this->table ";

        }

        return $this->pdo->exec($sql);
    }

    function del(...$arg){
        $sql="DELETE FROM $this->table ";


        return $this->pdo->exec($sql);
    }

    private function a2s($array){

    }


    function sum(){
        $sql="SELECT sum(?) FROM $this->table ";


        return $this->pdo->query($sql)->fetchColumn();
    }

    function max(){
        $sql="SELECT max(?) FROM $this->table ";

        return $this->pdo->query($sql)->fetchColumn();
    }

    function min(){
        $sql="SELECT min(?) FROM $this->table ";

        return $this->pdo->query($sql)->fetchColumn();
    }

    function count(){
        $sql="SELECT count(`id`) FROM $this->table ";


        return $this->pdo->query($sql)->fetchColumn();
    }


    function q($sql){
        
        return $this->pdo->query($sql)->fetchAll();
    }
}


function to($url){
    header("location:".$url);
}

function dd($array){
    echo "<pre>";
    print_r($array);
    echo "</pre>";
}


