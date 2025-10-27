<?php

namespace Drupal\simple_voting_system\Service;

use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\user\Entity\User;

/**
 * Handles the business logic for voting.
 */
class VotingService {

  public function __construct(
    protected EntityTypeManagerInterface $entityTypeManager
  ) {}

  /**
   * Registers a vote if not already voted.
   *
   * @param int $user_id
   * @param int $question_id
   * @param int $answer_id
   * @return array
   */
  public function registerVote(int $user_id, int $question_id, int $answer_id): array {
    $vote_storage = $this->entityTypeManager->getStorage('vote');
    $answer_storage = $this->entityTypeManager->getStorage('answer');
    $question_storage = $this->entityTypeManager->getStorage('question');

    // Validate entities.
    $user = User::load($user_id);
    if (!$user) {
      return ['status' => 'error', 'code' => 400, 'message' => 'Invalid user.'];
    }

    $question = $question_storage->load($question_id);
    if (!$question) {
      return ['status' => 'error', 'code' => 404, 'message' => 'Question not found.'];
    }

    $answer = $answer_storage->load($answer_id);
    if (!$answer) {
      return ['status' => 'error', 'code' => 404, 'message' => 'Answer not found.'];
    }

    // Check duplicate vote.
    $existing_vote = $vote_storage->loadByProperties([
      'user_id' => $user_id,
      'question_id' => $question_id,
    ]);

    if (!empty($existing_vote)) {
      return ['status' => 'error', 'code' => 409, 'message' => 'User has already voted for this question.'];
    }

    // Create new vote.
    $vote = $vote_storage->create([
      'user_id' => $user_id,
      'question_id' => $question_id,
      'answer_id' => $answer_id,
      'created_at' => time(),
    ]);
    $vote->save();

    // Increment votes count.
    $current_count = $answer->get('votes_count')->value ?? 0;
    $answer->set('votes_count', $current_count + 1);
    $answer->save();

    // ✅ NEW: Return results if question.show_results = true
    $show_results = (bool) $question->get('show_results')->value;
    if ($show_results) {
      $answers = $this->entityTypeManager->getStorage('answer')
        ->loadByProperties(['question_id' => $question_id]);

      $results = array_map(fn($a) => [
        'answer_id' => $a->id(),
        'title' => $a->get('title')->value,
        'votes_count' => (int) $a->get('votes_count')->value,
      ], $answers);

      return [
        'status' => 'success',
        'code' => 200,
        'message' => 'Vote registered successfully. Showing results.',
        'results' => [
          'question_id' => $question_id,
          'title' => $question->get('title')->value,
          'results' => $results,
        ],
      ];
    }

    // Default: return simple success message
    return ['status' => 'success', 'code' => 200, 'message' => 'Vote registered successfully.'];
  }


  /**
   * Returns aggregated results for a question.
   */
  public function getResults(int $question_id): array {
    $question = $this->entityTypeManager->getStorage('question')->load($question_id);
    if (!$question) {
      return ['status' => 'error', 'code' => 404, 'message' => 'Question not found.'];
    }

    if (!(bool) $question->get('show_results')->value) {
      return ['status' => 'error', 'code' => 403, 'message' => 'Results are hidden for this question.'];
    }

    $answers = $this->entityTypeManager->getStorage('answer')
      ->loadByProperties(['question_id' => $question_id]);

    $results = array_map(fn($a) => [
      'answer_id' => $a->id(),
      'title' => $a->get('title')->value,
      'votes_count' => (int) $a->get('votes_count')->value,
    ], $answers);

    return [
      'status' => 'success',
      'code' => 200,
      'data' => [
        'question_id' => $question_id,
        'title' => $question->get('title')->value,
        'results' => $results,
      ],
    ];
  }

}
