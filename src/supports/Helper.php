<?php 
declare(strict_types= 1);
class Helper{

    private $database = null;

    public function __construct() {
        $this->database = new Database();
    }

    public function executeQuery($sql,$params = []) {
        $req = $this->database->connect()->prepare($sql);
        $req->execute($params);
        $this->database->disconnect();
        return $req;
    }

    public function selectAll($sql,$params = []) {
        $req = $this->executeQuery($sql,$params);
        return $req->fetchAll(PDO::FETCH_OBJ);
    }

    public function selectOne($sql,$params = []) {
        $req = $this->executeQuery($sql,$params);
        return $req->fetch(PDO::FETCH_OBJ);
    }

    public function insert($sql,$params = []) {
        $req = $this->executeQuery($sql,$params);
        return $req->rowCount();
    }

    public function update($sql,$params = []) {
        $req = $this->executeQuery($sql,$params);
        return $req->rowCount();
    }

    public function delete($sql,$params = []) {
        $req = $this->executeQuery($sql,$params);
        return $req->rowCount();
    }

}