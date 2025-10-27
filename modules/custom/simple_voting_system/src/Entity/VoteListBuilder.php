<?php

namespace Drupal\simple_voting_system\Entity;

use Drupal\Core\Entity\EntityInterface;
use Drupal\Core\Entity\EntityListBuilder;
use Drupal\Core\Link;

/**
 * Defines a custom list builder for Votes.
 */
class VoteListBuilder extends EntityListBuilder {

  /**
   * {@inheritdoc}
   */
  public function buildHeader() {
    $header['id'] = $this->t('ID');
    $header['user'] = $this->t('User');
    $header['question'] = $this->t('Question');
    $header['answer'] = $this->t('Answer');
    $header['created_at'] = $this->t('Date');
    return $header + parent::buildHeader();
  }

  /**
   * {@inheritdoc}
   */
  public function buildRow(EntityInterface $entity) {
    /** @var \Drupal\simple_voting_system\Entity\Vote $entity */
    $user = $entity->get('user_id')->entity;
    $question = $entity->get('question_id')->entity;
    $answer = $entity->get('answer_id')->entity;

    $row['id'] = $entity->id();
    $row['user'] = $user ? $user->label() : '—';
    $row['question'] = $question ? $question->label() : '—';
    $row['answer'] = $answer ? $answer->label() : '—';
    $row['created_at'] = date('d/m/Y H:i', $entity->get('created_at')->value ?? time());

    return $row + parent::buildRow($entity);
  }

  /**
   * {@inheritdoc}
   */
  public function render() {
    $build = parent::render();
    $build['table']['#empty'] = $this->t('No votes recorded.');

    return $build;
  }

}
