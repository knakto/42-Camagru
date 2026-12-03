<?php declare(strict_types=1);
namespace users;

use database\Query;
use database\Database;
use http\ResponseHelper;
use http\RequestHelper;
use Throwable;

class Users
{
  private function currentUserId(): string
  {
    // Authentication middleware has already populated this session value.
    return (string)$_SESSION['user_id'];
  }

  private function validateText(mixed $value, string $field): string
  {
    if (!is_string($value))
      ResponseHelper::invalidRequest("$field must be a string.", 'INVALID_FIELD');

    $value = trim($value);
    if ($value === '' || strlen($value) > 255)
      ResponseHelper::invalidRequest("$field must contain between 1 and 255 characters.", 'INVALID_FIELD');

    return $value;
  }

  /** GET /api/v1/users/me */
  public function getPrivateData(): never
  {
    $user = Query::select([
      'table' => 'users',
      'fields' => ['user_id', 'username', 'email', 'fullname', 'created_at'],
      'where' => ['user_id = :uid' => ['uid' => $this->currentUserId()]]
    ])->get();

    if ($user === null)
      ResponseHelper::notfound("Missing user");

    ResponseHelper::success("Get private data success", $user);
  }

  /** GET /api/v1/users/{user}; router must pass the path parameter as $user. */
  //@param array $user
  public function getPublicData(array $user): never
  {
    $username = trim($user[3]);
    if ($username === '')
      ResponseHelper::invalidRequest('Username is required.', 'MISSING_USERNAME');

    $data = Query::select([
      'table' => 'users',
      'fields' => ['fullname', 'username'],
      'where' => [
        "username = :username AND status = 'active'" => [
          'username' => $username
        ]
      ]
    ])->get();

    if ($data === null)
      ResponseHelper::notfound("Missing user");

    ResponseHelper::success("Get public data success", $data);
  }

  /** PATCH /api/v1/users/me */
  public function modifyMyData():never
  {
    $allowed = ['username', 'fullname', 'email'];
    RequestHelper::checkAllowedBody($allowed);
    $body = RequestHelper::getJsonBody();

    $set = [];
    foreach ($allowed as $field) {
      if (array_key_exists($field, $body))
        $set[$field] = $this->validateText($body[$field], $field);
    }

    if ($set === [])
      ResponseHelper::invalidRequest('Provide username or fullname to update.', 'EMPTY_UPDATE');

    $userId = $this->currentUserId();

    if (isset($set['username'])) {
      $existing = Query::select([
        'table' => 'users',
        'fields' => ['user_id'],
        'where' => [
          'username = :username AND user_id <> :uid' => [
            'username' => $set['username'],
            'uid' => $userId
          ]
        ]
      ])->get();

      if ($existing !== null)
        ResponseHelper::conflict("Username already exists");
    }

    if (isset($set['email'])) {
      $existing = Query::select([
        'table' => 'users',
        'fields' => ['user_id'],
        'where' => [
          'email = :email AND user_id <> :uid' => [
            'email' => $set['email'],
            'uid' => $userId
          ]
        ]
      ])->get();

      if ($existing !== null)
        ResponseHelper::conflict("Email already exists");
    }

    Query::update([
      'table' => 'users',
      'set' => $set,
      'where' => ['user_id = :uid' => ['uid' => $userId]]
    ]);

    ResponseHelper::success("Profile updated successfully");
  }

  /** PATCH /api/v1/users/me/password */
  public function changeMyPassword(): never
  {
    RequestHelper::checkAllowedBody(['password']);
    $body = RequestHelper::getJsonBody();
    if (!is_string($body['password']))
      ResponseHelper::invalidRequest('Password is required.', 'MISSING_PASSWORD');

    $password = $body['password'];

    // At least 8 characters, one lowercase, one uppercase and one digit;
    // special characters are not accepted (matching the password rule discussed).
    if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])[A-Za-z0-9]{8,}$/', $password))
      ResponseHelper::unprocess("Invalid password format");

    Query::update([
      'table' => 'users',
      'set' => ['password' => password_hash($password, PASSWORD_DEFAULT)],
      'where' => ['user_id = :uid' => ['uid' => $this->currentUserId()]]
    ]);

    ResponseHelper::success("Password changed successfully");
  }

  /** DELETE /api/v1/users/me */
  public function deleteUser():never
  {
    $userId = $this->currentUserId();
    $pdo = Database::getInstance()->getPDO();

    $pdo->beginTransaction();
    try {
      // Collect this user's posts before deleting them.
      $posts = Query::select([
        'table' => 'posts',
        'fields' => ['post_id'],
        'where' => ['user_id = :uid' => ['uid' => $userId]]
      ])->getAll();

      // Remove comments and likes authored by this user.
      Query::delete([
        'table' => 'comments',
        'where' => ['user_id = :uid' => ['uid' => $userId]]
      ]);
      Query::delete([
        'table' => 'likes',
        'where' => ['user_id = :uid' => ['uid' => $userId]]
      ]);

      // Remove interactions belonging to the user's posts as well.
      foreach ($posts as $post) {
        $postId = $post['post_id'];
        Query::delete([
          'table' => 'comments',
          'where' => ['post_id = :pid' => ['pid' => $postId]]
        ]);
        Query::delete([
          'table' => 'likes',
          'where' => ['post_id = :pid' => ['pid' => $postId]]
        ]);
      }

      Query::delete([
        'table' => 'posts',
        'where' => ['user_id = :uid' => ['uid' => $userId]]
      ]);
      Query::delete([
        'table' => 'verify',
        'where' => ['user_id = :uid' => ['uid' => $userId]]
      ]);
      Query::delete([
        'table' => 'settings',
        'where' => ['user_id = :uid' => ['uid' => $userId]]
      ]);
      Query::delete([
        'table' => 'users',
        'where' => ['user_id = :uid' => ['uid' => $userId]]
      ]);

      $pdo->commit();
    } catch (Throwable $error) {
      if ($pdo->inTransaction())
        $pdo->rollBack();
      throw $error;
    }

    // Invalidate the authenticated session after the account is deleted.
    $_SESSION = [];
    if (session_status() === PHP_SESSION_ACTIVE)
      session_destroy();

    // HTTP 204 responses should not contain a response body.
    ResponseHelper::deleted();
  }

  /** GET /api/v1/users/posts */
  public function getMyPost(): never
  {
    $rows = Query::select([
      'table' => 'posts',
      'fields' => ['post_id', 'picture_path', 'created_at'],
      'where' => ['user_id = :uid' => ['uid' => $this->currentUserId()]]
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
        'image' => $row['picture_path'],
        'like' => (int)($likeRow['like_count'] ?? 0)
      ];
    }

    ResponseHelper::success("Get posts successfully", ['posts' => $posts]);
  }


  // link stack overflow `https://stackoverflow.com/questions/2040240/php-function-to-generate-v4-uuid`
  static function uuid():string {
    $uuid = array(
      'time_low'  => 0,
      'time_mid'  => 0,
      'time_hi'  => 0,
      'clock_seq_hi' => 0,
      'clock_seq_low' => 0,
      'node'   => array()
    );

    $uuid['time_low'] = mt_rand(0, 0xffff) + (mt_rand(0, 0xffff) << 16);
    $uuid['time_mid'] = mt_rand(0, 0xffff);
    $uuid['time_hi'] = (4 << 12) | (mt_rand(0, 0x1000));
    $uuid['clock_seq_hi'] = (1 << 7) | (mt_rand(0, 128));
    $uuid['clock_seq_low'] = mt_rand(0, 255);

    for ($i = 0; $i < 6; $i++) {
      $uuid['node'][$i] = mt_rand(0, 255);
    }

    $uuid = sprintf('%08x-%04x-%04x-%02x%02x-%02x%02x%02x%02x%02x%02x',
      $uuid['time_low'],
      $uuid['time_mid'],
      $uuid['time_hi'],
      $uuid['clock_seq_hi'],
      $uuid['clock_seq_low'],
      $uuid['node'][0],
      $uuid['node'][1],
      $uuid['node'][2],
      $uuid['node'][3],
      $uuid['node'][4],
      $uuid['node'][5]
    );

    return $uuid;
  }
}

