<?php

class Movie
{

  public $id;
  public $title;
  public $description;
  public $year_release;
  public $image;
  public $user_id;
  public $category_id;
  public $count_note;
  public $note_movie;
  public $category_name;

  public function query($where, $params)
  {
    $database = new Database(config('database'));

    return $database->query(
      "SELECT
      m.*,
      ROUND(SUM(e.note) / 5.0, 1) as note_movie,
      COUNT(e.id) as count_note,
      c.name as category_name
    FROM movies m
    LEFT JOIN evaluation e ON e.movie_id = m.id
    LEFT JOIN categories c ON c.id = m.category_id
    WHERE $where
    GROUP BY m.id, c.name",
      self::class,
      $params
    );
  }

  public static function get($id)
  {
    return (new self)->query('m.id = :id', params: ['id' => $id])->fetch();
  }

  public static function search($user_id = null, $filter = null)
  {
    $conditions = ["1=1"];
    $params = [];

    if ($user_id) {
      $conditions[] = "m.user_id = :user_id";
      $params['user_id'] = $user_id;
    }
    if ($filter) {
      $conditions[] = "m.title LIKE :filter";
      $params['filter'] = "%$filter%";
    }

    return (new self)->query(implode(' AND ', $conditions), $params)->fetchAll();
  }

  public static function create($data)
  {
    $database = new Database(config('database'));
    return $database->query(
      "INSERT INTO movies (title, description, year_release, user_id, category_id, image)
              VALUES (:title, :description, :year_release, :user_id, :category_id, :image)",
      params: $data
    );
  }

  public static function all($filter)
  {
    return (new self)->query('m.title LIKE :filter', ['filter' => "%$filter%"])->fetchAll();
  }

  public static function myMovies($user_id)
  {
    return (new self)->query('m.user_id = :user_id', params: ['user_id' => $user_id])->fetchAll();
  }
}
