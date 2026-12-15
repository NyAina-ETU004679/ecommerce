<?php

namespace app\models;

use PDO;

class categorie{
    public function __construct(private PDO $db){}

    function liste_categories(){
        $st = $this->db->query("select * from categorie");
        return $st->fetchAll();
    }
}