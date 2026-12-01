<?php declare(strict_types=1); namespace http;

use http\Response;

class ServerCheck
{
  function isAuth():Response
  {
    return new Response(200, "Authen");
  }

  function health():Response
  {
    return new Response(200, "Healthy");
  }
}
