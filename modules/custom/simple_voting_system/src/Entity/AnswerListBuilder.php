<?php

namespace Drupal\simple_voting_system\Entity;

use Drupal\Core\Entity\EntityInterface;
use Drupal\Core\Entity\EntityListBuilder;
use Drupal\Core\Link;
use Drupal\Core\Url;

/**
 * Defines a custom list builder for Answers.
 */
class AnswerListBuilder extends EntityListBuilder {

  /**
   * {@inheritdoc}
   */
  public function buildHeader() {
    $header['id'] = $this->t('ID');
    $header['title'] = $this->t('Answer Title');
    $header['question'] = $this->t('Question');
    $header['votes_count'] = $this->t('Votes');
    $header['has_image'] = $this->t('Image');
    return $header + parent::buildHeader();
  }

  /**
   * {@inheritdoc}
   */
  public function buildRow(EntityInterface $entity) {
    /** @var \Drupal\simple_voting_system\Entity\Answer $entity */
    $question = $entity->get('question_id')->entity;

    $row['id'] = $entity->id();
    $row['title'] = Link::createFromRoute(
      $entity->label(),
      'entity.answer.edit_form',
      ['answer' => $entity->id()]
    );
    $row['question'] = $question ? $question->label() : '—';
    $row['votes_count'] = $entity->get('votes_count')->value ?? 0;
    $row['has_image'] = $entity->get('image')->entity ? '🖼️' : '—';

    return $row + parent::buildRow($entity);
  }

  /**
   * {@inheritdoc}
   */
  public function render() {
    $build = parent::render();
    $build['table']['#empty'] = $this->t('No answers available.');

    // Add "Add Answer" button
    $build['add_link'] = [
      '#type' => 'link',
      '#title' => $this->t('+ Add Answer'),
      '#url' => Url::fromRoute('entity.answer.add_form'),
      '#attributes' => ['class' => ['button', 'button--primary']],
      '#weight' => -10,
    ];

    return $build;
  }

}
