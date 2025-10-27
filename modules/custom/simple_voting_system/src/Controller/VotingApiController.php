<?php

namespace Drupal\simple_voting_system\Controller;

use Drupal\Core\Controller\ControllerBase;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Drupal\simple_voting_system\Service\VotingService;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Handles external API endpoints for Simple Voting System.
 */
class VotingApiController extends ControllerBase {

  public function __construct(
    protected VotingService $votingService
  ) {}

  public static function create(ContainerInterface $container) {
    return new static(
      $container->get('simple_voting_system.voting_service')
    );
  }

  /**
   * GET /api/v1/questions
   */
  public function getQuestions(): JsonResponse {
    $storage = \Drupal::entityTypeManager()->getStorage('question');
    $questions = $storage->loadByProperties(['is_active' => TRUE]);

    $data = [];
    foreach ($questions as $question) {
      $answers = \Drupal::entityTypeManager()->getStorage('answer')
        ->loadByProperties(['question_id' => $question->id()]);

      $data[] = [
        'id' => $question->id(),
        'title' => $question->get('title')->value,
        'description' => $question->get('description')->value,
        'show_results' => (bool) $question->get('show_results')->value,
        'answers' => array_map(function ($a) {
          return [
            'id' => $a->id(),
            'title' => $a->get('title')->value,
            'description' => $a->get('description')->value,
            'image' => $a->get('image')->entity ? file_create_url($a->get('image')->entity->getFileUri()) : null,
          ];
        }, $answers),
      ];
    }

    return new JsonResponse($data);
  }

  /**
   * GET /api/v1/questions/{id}
   */
  public function getQuestion($id): JsonResponse {
    $question = \Drupal::entityTypeManager()->getStorage('question')->load($id);
    if (!$question) {
      return new JsonResponse(['error' => 'Question not found'], 404);
    }

    $answers = \Drupal::entityTypeManager()->getStorage('answer')
      ->loadByProperties(['question_id' => $question->id()]);

    return new JsonResponse([
      'id' => $question->id(),
      'title' => $question->get('title')->value,
      'description' => $question->get('description')->value,
      'show_results' => (bool) $question->get('show_results')->value,
      'answers' => array_map(function ($a) {
        return [
          'id' => $a->id(),
          'title' => $a->get('title')->value,
          'description' => $a->get('description')->value,
          'image' => $a->get('image')->entity ? file_create_url($a->get('image')->entity->getFileUri()) : null,
        ];
      }, $answers),
    ]);
  }

  /**
   * POST /api/v1/vote
   */
  public function postVote(Request $request): JsonResponse {
    $data = json_decode($request->getContent(), TRUE);

    if (empty($data['user_id']) || empty($data['question_id']) || empty($data['answer_id'])) {
      return new JsonResponse(['error' => 'Missing parameters'], 400);
    }

    $result = $this->votingService->registerVote(
      (int) $data['user_id'],
      (int) $data['question_id'],
      (int) $data['answer_id']
    );

    if ($result['status'] === 'error') {
      return new JsonResponse(['error' => $result['message']], $result['code']);
    }

    // ✅ If results are present, return them along with the message.
    $response = ['message' => $result['message']];
    if (isset($result['results'])) {
      $response['results'] = $result['results'];
    }

    return new JsonResponse($response, $result['code']);
  }


  /**
   * GET /api/v1/results/{question_id}
   */
  public function getResults($question_id): JsonResponse {
    $result = $this->votingService->getResults((int) $question_id);

    if ($result['status'] === 'error') {
      return new JsonResponse(['error' => $result['message']], $result['code']);
    }

    return new JsonResponse($result['data']);
  }

}
