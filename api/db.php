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
        if(isset($arg[0])){
            if(is_array($arg[0])){
                $tmp=$this->a2s($arg[0]);
                $sql .= " WHERE ".join(" && ",$tmp);
            }else{
                $sql .= $arg[0];
            }
        }

        if(isset($arg[1])){
                $sql .= $arg[1];
        }
        //echo $sql;
        return $this->pdo->query($sql)->fetchAll();
    }

    function find(...$arg){
        $sql="SELECT * FROM $this->table ";
        
            if(is_array($arg[0])){
                $tmp=$this->a2s($arg[0]);
                $sql .= " WHERE ".join(" && ",$tmp);
            }else{
                $sql .= " WHERE `id`='{$arg[0]}'";
            }

        //echo sql;
        return $this->pdo->query($sql)->fetch();
    }

    function save($array){
        if(isset($array['id'])){
            //update
            $sql="UPDATE $this->table SET ";
            $tmp=$this->a2s($array);
            $sql .= join(",",$tmp);
            $sql .=" WHERE `id`='{$array['id']}'";

        }else{
            //insert
            $sql="INSERT INTO $this->table ";
            $cols=array_keys($array);
            $sql .= "(`".join("`,`",$cols)."`)";
            $sql .= " VALUES('".join("','",$array) ."')";

        }
        //echo $sql;
        return $this->pdo->exec($sql);
    }

    function del(...$arg){
        $sql="DELETE FROM $this->table ";
        if(is_array($arg[0])){
            $tmp=$this->a2s($arg[0]);
            $sql .= " WHERE ".join(" && ",$tmp);
        }else{
            $sql .= " WHERE `id`='{$arg[0]}'";
        }
        return $this->pdo->exec($sql);
    }

    private function a2s($array){
            $tmp=[];
        foreach($array as $key => $value){
            $tmp[]="`$key` = '$value'";
        }

        return $tmp;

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


$Tran=new DB('transactions');

dd($Tran->find(['account'=>'悠遊卡']));