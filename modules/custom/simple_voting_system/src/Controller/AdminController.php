<?php

namespace Drupal\simple_voting_system\Controller;

use Drupal\Core\Controller\ControllerBase;

class AdminController extends ControllerBase {

  public function dashboard() {
    $build = [
      '#markup' => '
        <h2>Simple Voting System</h2>
        <p>Use o menu lateral para gerenciar:</p>
        <ul>
          <li><a href="/admin/config/simple-voting/questions">Perguntas</a></li>
          <li><a href="/admin/config/simple-voting/answers">Respostas</a></li>
          <li><a href="/admin/config/simple-voting/votes">Votos</a></li>
        </ul>
      ',
    ];

    return $build;
  }
}
