<?php declare(strict_types=1); namespace router;

use Throwable;
use http\ApiException;
use http\Http;
use http\ServerCheck;
use users\PasswordReset;
use users\Users;
use users\Auth;
use email\EmailVerify;

readonly class enpoint
{
  public const GET="GET";
  public const POST="POST";
  public const PATCH="PATCH";
  public const DELETE="DELETE";
  public function __construct(
    public string $path,
    public string $method,
    public bool $usePermission,
    public string $classCallback,
    public string $functionCAllback
  ){}
}

const ENPOINT = [
  new enpoint("/api/v1/health", enpoint::GET, false, ServerCheck::class, "health"),
  new enpoint("/api/v1/is-auth", enpoint::GET, true, ServerCheck::class, "isAuth"),

  new enpoint("/api/v1/auth/login", enpoint::POST, false, Auth::class, "login"),
  new enpoint("/api/v1/auth", enpoint::POST, false, Auth::class, "register"),
  new enpoint("/api/v1/auth", enpoint::DELETE, true, Auth::class, "logout"),

  new enpoint("/api/v1/password-reset/resend", enpoint::POST, false, PasswordReset::class, "resendReset"),
  new enpoint("/api/v1/password-reset", enpoint::POST, false, PasswordReset::class, "resetPassword"),
  new enpoint("/api/v1/password-reset", enpoint::GET, false, PasswordReset::class, "resetValidCheck"),

  new enpoint("/api/v1/email-verification/resend", enpoint::POST, false, EmailVerify::class, "resendVerify"),
  new enpoint("/api/v1/email-verification", enpoint::POST, false, EmailVerify::class, "emailVerify"),

  new enpoint("/api/v1/{path}/{id}", enpoint::POST, false, Users::class, "hello"),
];

class Router
{
  public static function init():void
  {
    try{

      session_start();
      $path = self::urlPath();
      $enpoint = self::matchesEnpoint($path);
      $instance = new ($enpoint->classCallback)();
      $method = $enpoint->functionCAllback;
      $result = $instance->{$method}($path);
      Http::res($result->code)
        ->success(true)
        ->message($result->message)
        ->data($result->data)
        ->send();
    
    }catch(ApiException $e)
    {
      Http::res($e->errorCode)
        ->success(false)
        ->error($e->errorBody)
        ->send();
    }catch(Throwable $e)
    {
      Http::res(500)
        ->success(false)
        ->error([
          'message' => $e->getMessage(),
          'error_file' => basename($e->getFile()),
          'error_line' => $e->getLine()
        ])
        ->send();
    }
  }

  /**
   * @param list<string> $path
   */
  public static function matchesEnpoint(array $path): enpoint|null
  {
    $method = $_SERVER["REQUEST_METHOD"];
    foreach(ENPOINT as $key => $enpoint)
    {
      if (self::matches($path, $enpoint->path) && $enpoint->method === $method)
      {
        if ($enpoint->usePermission === true && !isset($_SESSION['user_id']))
          throw new ApiException(401, [
            "message" => "Invalid request.",
            'error' => 'UNAUTHORIZED'
          ]);
        return $enpoint;
      }
    }
    throw new ApiException(404, [
      'message' => 'Enpoint not found.',
      'error' => 'WRONG_API_ENPOINT'
    ]);
  }

  /**
   * @param list<string> $path
   */
  public static function rawPath(array $path):string
  {
    return "/".implode('/', $path);
  }

  /**
   * @return list<string> $arrPath
   */
  public static function urlPath(): array
  {
    $rawPath = parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH);
    $arrPath = explode('/', trim($rawPath, '/'));
    return $arrPath;
  }

  /**
   * cmp $urlPath (["users", "knakto", "posts", "18", "likes"])
   * with $pattern ("/users/{username}/posts/{id}/likes")
   *
   * @param list<string> $urlPath
   */
  public static function matches(array $urlPath, string $pattern): bool
  {
    $patternSegments = self::splitPath($pattern);

    if (count($urlPath) !== count($patternSegments)) {
      return false;
    }

    foreach ($patternSegments as $index => $segment) {
      if (self::isDynamicSegment($segment)) {
        if ($urlPath[$index] === '') {
          return false;
        }
        continue;
      }

      if ($urlPath[$index] !== $segment) {
        return false;
      }
    }

    return true;
  }

  private static function isDynamicSegment(string $segment): bool
  {
    return str_starts_with($segment, '{') && str_ends_with($segment, '}');
  }

  /**
   * @return list<string>
   */
  private static function splitPath(string $path): array
  {
    $trimmed = trim($path, '/');
    if ($trimmed === '') {
      return [];
    }

    return explode('/', $trimmed);
  }
}
