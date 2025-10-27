<?php

namespace Drupal\simple_voting_system\Controller;

use Drupal\Core\Controller\ControllerBase;
use Symfony\Component\HttpFoundation\Response;

class TestController extends ControllerBase {

  public function test(): Response {
    return new Response('<h2>Simple Voting System is working!</h2>');
  }

}
