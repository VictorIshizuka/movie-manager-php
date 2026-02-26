<?php

class Evaluation
{
  public $id;
  public $user_id;
  public $movie_id;
  public $comment;
  public $note;
  public $name_user_comment;

  public static function allByMovie($movie_id)
  {
    $database = new Database(config('database'));
    return $database->query(
      "SELECT e.*, u.name as name_user_comment 
             FROM evaluation e 
             LEFT JOIN users u ON u.id = e.user_id 
             WHERE e.movie_id = :id",
      self::class,
      ['id' => $movie_id]
    )->fetchAll();
  }

  public static function create($data)
  {
    $database = new Database(config('database'));
    return $database->query(
      "INSERT INTO evaluation (comment, note, user_id, movie_id) 
             VALUES (:comment, :note, :user_id, :movie_id)",
      params: $data
    );
  }
}
