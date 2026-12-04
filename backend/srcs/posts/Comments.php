<?php declare(strict_types=1); namespace posts;

use database\Query;
use http\RequestHelper;
use http\ResponseHelper;

class Comments 
{
  //@param array $path
  function addComment(array $path): never
  {
    if (!ctype_digit((string)$path[3]))
      ResponseHelper::invalidRequest("Missing post ID");
    RequestHelper::checkAllowedBody(['comment']);

    $comment = RequestHelper::getJsonBody()['comment'];
    $post_id = filter_var($path[3], FILTER_VALIDATE_INT);
    $user_id = $_SESSION['user_id'];

    $post = Query::select([
      'table' => 'posts',
      'fields' => 'post_id',
      'where' => ['post_id = :id' => ['id' => $post_id]]
    ])->get();

    if ($post === null)
      ResponseHelper::invalidRequest("Missing post");

    Query::insert([
      'table' => 'comments',
      'set' => ['comment' => $comment, 'user_id' => $user_id, 'post_id' => $post_id]
    ]);
    ResponseHelper::created("Comment successfully");
  }

  //@param array $path
  function getComments(array $path): never
  {
    if (!ctype_digit((string)$path[3]))
      ResponseHelper::invalidRequest("Missing post ID");

    $post_id = filter_var($path[3], FILTER_VALIDATE_INT);

    $comments = Query::select([
      'table' => 'comments',
      'fields' => ['comment_id', 'comment', 'user_id'],
      'where' => ['post_id = :id' => ['id' => $post_id]],
      'extra' => "ORDER BY created_at DESC"
    ])->getAll();

    ResponseHelper::success("Get comments successfully", $comments);
  }

  //@param array $path
  function delComment(array $path):never
  {
    if (!ctype_digit((string)$path[3]))
      ResponseHelper::invalidRequest("Missing post ID");

    if (!ctype_digit((string)$path[5]))
      ResponseHelper::invalidRequest("Missing comment ID");

    $post_id = filter_var($path[3], FILTER_VALIDATE_INT);
    $comment_id = filter_var($path[5], FILTER_VALIDATE_INT);
    $user_id = $_SESSION['user_id'];

    $comments = Query::select([
      'table' => 'comments',
      'fields' => ['comment'],
      'where' => ['user_id = :uid and post_id = :id and comment_id = :cid'
      => ['uid' => $user_id, 'id' => $post_id, 'cid' => $comment_id]]
    ])->get();

    if ($comments === null)
      ResponseHelper::invalidRequest("Forbidden");

    Query::delete([
      'table' => 'comments',
      'where' => ['user_id = :uid and post_id = :id and comment_id = :cid'
      => ['uid' => $user_id, 'id' => $post_id, 'cid' => $comment_id]]
    ]);
    ResponseHelper::deleted();
  }
}
