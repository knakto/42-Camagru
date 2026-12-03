<?php declare(strict_types=1); namespace posts;

use database\Query;
use http\RequestHelper;
use users\Users;
use http\ResponseHelper;
use finfo;

readonly Class interfacePost
{
  public function __construct(
    public string $picture,
    public string $user_id,
    public int    $post_id,
    public string $created_at,
    public string $updated_at
  ) { }
}

class Posts
{
  private function checkUserExists(string $userId): bool
  {
    $user = Query::select([
      'table' => 'users',
      'fields' => 'user_id',
      'where' => ['user_id = :uid' => ['uid' => $userId]]
    ])->get();

    if($user === null)
      return false;
    return true;
  }

  private function checkIsImage(string $filePath): bool
  {
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime  = $finfo->file($filePath);

    $allowedMimes = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/gif'  => 'gif',
        'image/webp' => 'webp',
    ];
    if (!isset($allowedMimes[$mime]))
      return false;

    $imageInfo = @getimagesize($filePath);
    if ($imageInfo === false)
      return false;
    return true;
  }

  /**
   * @param array $file is file from $_FILES
   * 
   */
  private function newPost(string $userId, array $file):never
  {
    if (!$this->checkUserExists($userId))
      ResponseHelper::invalidRequest("Missing user");

    if ($file['size'] > 5 * 1024 * 1024)
      ResponseHelper::tooLarge("Content must equal or smaller than 5mb");

    if (!$this->checkIsImage($file['tmp_name']))
      ResponseHelper::invalidRequest("File must be image");

    $uploadPath = "/uploads/posts";
    $filename = Users::uuid();

    if (isset($file['error'])
      && isset($file['tmp_name'])
      && $file['error'] === UPLOAD_ERR_OK)
    {
      $tmp_path = $file['tmp_name'];
      $des_path = $uploadPath.$filename;
      if (move_uploaded_file($tmp_path, "/var/www/html".$des_path))
      {
        Query::insert([
          'table' => 'posts',
          'set' => ['user_id' => $userId, 'picture_path' => $des_path],
        ]);
        ResponseHelper::success("Create new post successfully");
      }
      ResponseHelper::serverError("Movefile failed");
    }
    ResponseHelper::invalidRequest("Wrong file data");
  }

  private function getPostById(int $id):never
  {
    $post = Query::select([
      'table' => 'posts',
      'fields' => ['picture_path', 'created_at'],
      'where' => ['post_id = :id' => ['id' => $id]]
    ])->get();

    if ($post === null)
      ResponseHelper::invalidRequest("Missing post");

    $like = Query::select([
      'table' => 'likes',
      'fields' => 'COUNT(*) AS like_count',
      'where' => ['post_id = :id' => ['id' => $id]]
    ])->get();

    $result = [
      'post_id' => $id,
      'created_at' => $post['created_at'],
      'image' => $post['picture_path'],
      'like' => (int)($like['like_count'] ?? 0)
    ];
    ResponseHelper::success("Get posts successfully", ['posts' => $result]);
  }

  private function getAllPosts():never
  {
    $limit = "LIMIT 20";
    $offset = "OFFSET 0";
    $maxLimit = 100;

    if (isset($_GET['limit']))
    {
      if (!ctype_digit($_GET['limit']))
        ResponseHelper::invalidRequest("Limit must be integer");
      if ((int)$_GET['limit'] > $maxLimit)
        ResponseHelper::invalidRequest("Limit cannot exceed 100");
      $limit = "LIMIT ".$_GET['limit'];
    }
    if (isset($_GET['offset']))
    {
      if (!ctype_digit($_GET['offset']))
        ResponseHelper::invalidRequest("Offset must be integer");
      $offset = "OFFSET ".$_GET['offset'];
    }

    $rows = Query::select([
      'table' => 'posts',
      'fields' => ['post_id', 'picture_path', 'created_at'],
      'where' => ['1' => []],
      'extra' => "ORDER BY created_at DESC $limit $offset"
    ])->getAll();

    $posts = [];
    foreach ($rows as $row) {
      $likeRow = Query::select([
        'table' => 'likes',
        'fields' => 'COUNT(*) AS like_count',
        'where' => ['post_id = :pid' => ['pid' => $row['post_id']]]
      ])->get();

      $posts[] = [
        'post_id' => $row['post_id'],
        'created_at' => $row['created_at'],
        'image' => $row['picture_path'],
        'like' => (int)($likeRow['like_count'] ?? 0)
      ];
    }

    ResponseHelper::success("Get posts successfully", ['posts' => $posts]);
  }

  public function addPost():never
  {
    if (!isset($_FILES['posts']))
      ResponseHelper::invalidRequest("Missing image to save");

    if (!isset($_FILES['posts']['tmp_name']))
      ResponseHelper::invalidRequest("Upload only one photo per post");

    $this->newPost($_SESSION['user_id'], $_FILES['posts']);
  }

  //@param array $path
  public function getPosts(array $path):never
  {
    if (count($path) == 4)
    {
      if (!ctype_digit((string)$path[3]))
        ResponseHelper::invalidRequest("Missing post ID");

      $this->getPostById(filter_var($path[3], FILTER_VALIDATE_INT));
    }
    $this->getAllPosts();
  }

  //@param array $path
  public function delPost(array $path):never
  {
    if (count($path) == 4)
    {
      if (!ctype_digit((string)$path[3]))
        ResponseHelper::invalidRequest("Missing post ID");

      $post_id = filter_var($path[3], FILTER_VALIDATE_INT);

      $searchPost = Query::select([
        'table' => 'posts',
        'fields' => 'post_id, user_id',
        'where' => ['post_id = :id' => ['id' => $post_id]]
      ])->get();

      if ($searchPost === null)
        ResponseHelper::invalidRequest("Missing post");

      if ($searchPost['user_id'] !== $_SESSION['user_id'])
        ResponseHelper::forbidden("User are not the owner");

      Query::delete([
        'table' => 'posts',
        'where' => ['post_id = :id' => ['id' => $post_id]]
      ]);
      ResponseHelper::deleted();
    }
    ResponseHelper::invalidRequest("Wrong url path");
  }
}
