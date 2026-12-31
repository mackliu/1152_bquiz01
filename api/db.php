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
        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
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
        return $this->pdo->query($sql)->fetch(PDO::FETCH_ASSOC);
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
        echo $sql;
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


    function sum($col,...$arg){
        $sql="SELECT sum(`$col`) FROM $this->table ";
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

        return $this->pdo->query($sql)->fetchColumn();
    }

    function max($col,...$arg){
        $sql="SELECT max(`$col`) FROM $this->table ";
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
        return $this->pdo->query($sql)->fetchColumn();
    }

    function min($col,...$arg){
        $sql="SELECT min(`$col`) FROM $this->table ";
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
        return $this->pdo->query($sql)->fetchColumn();
    }

    function count(...$arg){
        $sql="SELECT count(`id`) FROM $this->table ";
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

        return $this->pdo->query($sql)->fetchColumn();
    }


    function q($sql){
        
        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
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

$Title=new DB('title');
$Ad=new DB('ad');
$Admin=new DB('admin');
$Mvim=new DB('mvim');
$Image=new DB('image');
$News=new DB('news');
$Menu=new DB('menu');
$Bottom=new DB('bottom');
$Total=new DB('total');
