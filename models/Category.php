<?php

class Category {

public $id;
public $name;

public static function all(){
      $database = new Database(config('database'));

      return $database->query("SELECT * FROM categories")->fetchAll();
}
}