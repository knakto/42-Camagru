<?php declare(strict_types=1); namespace posts;

use database\Query;
use http\ResponseHelper;

class Likes
{
  //@param array $path
  function dislike(array $path):never
  {
    if (!ctype_digit((string)$path[3]))
      ResponseHelper::invalidRequest("Missing post ID");

    $post_id = filter_var($path[3], FILTER_VALIDATE_INT);
    $user_id = $_SESSION['user_id'];

    $like = Query::select([
      'table' => 'likes',
      'fields' => 'user_id',
      'where' => ['user_id = :uid and post_id = :id' => ['uid' => $user_id, 'id' => $post_id]]
    ])->get();

    if ($like === null)
      ResponseHelper::invalidRequest("User not like this post");

    Query::delete([
      'table' => 'likes',
      'where' => ['user_id = :uid and post_id = :id' => ['uid' => $user_id, 'id' => $post_id]]
    ]);
    ResponseHelper::deleted();
  }
    
  //@param array $path
  function like($path):never
  {
    if (!ctype_digit((string)$path[3]))
      ResponseHelper::invalidRequest("Missing post ID");

    $post_id = filter_var($path[3], FILTER_VALIDATE_INT);
    $user_id = $_SESSION['user_id'];

    $post = Query::select([
      'table' => 'posts',
      'fields' => 'post_id',
      'where' => ['post_id = :id' => ['id' => $post_id]]
    ])->get();

    if ($post === null)
      ResponseHelper::invalidRequest("Missing post");

    $like = Query::select([
      'table' => 'likes',
      'fields' => 'user_id',
      'where' => ['user_id = :uid and post_id = :id' => ['uid' => $user_id, 'id' => $post_id]]
    ])->get();

    if ($like !== null)
      ResponseHelper::invalidRequest("User already liked this post");

    Query::insert([
      'table' => 'likes',
      'set'   => ['user_id' => $user_id, 'post_id' => $post_id]
    ]);
    ResponseHelper::success("Liked successfully");
  }
}
