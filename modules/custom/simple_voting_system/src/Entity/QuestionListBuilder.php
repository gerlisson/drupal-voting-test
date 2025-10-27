<?php

namespace Drupal\simple_voting_system\Entity;

use Drupal\Core\Entity\EntityInterface;
use Drupal\Core\Entity\EntityListBuilder;
use Drupal\Core\Link;

/**
 * Defines a custom list builder for Questions.
 */
class QuestionListBuilder extends EntityListBuilder {

  /**
   * {@inheritdoc}
   */
  public function buildHeader() {
    $header['id'] = $this->t('ID');
    $header['title'] = $this->t('Title');
    $header['is_active'] = $this->t('Active');
    $header['show_results'] = $this->t('Show Results');
    return $header + parent::buildHeader();
  }

  /**
   * {@inheritdoc}
   */
  public function buildRow(EntityInterface $entity) {
    /** @var \Drupal\simple_voting_system\Entity\Question $entity */
    $row['id'] = $entity->id();
    $row['title'] = Link::createFromRoute(
      $entity->label(),
      'entity.question.edit_form',
      ['question' => $entity->id()]
    );
    $row['is_active'] = $entity->get('is_active')->value ? '✅' : '❌';
    $row['show_results'] = $entity->get('show_results')->value ? '✅' : '❌';
    return $row + parent::buildRow($entity);
  }

  /**
   * {@inheritdoc}
   * Add the "Add Question" button above the list.
   */
  public function render() {
    $build = parent::render();
    $build['table']['#empty'] = $this->t('No questions available.');
    $build['add_link'] = [
      '#type' => 'link',
      '#title' => $this->t('+ Add Question'),
      '#url' => \Drupal\Core\Url::fromRoute('entity.question.add_form'),
      '#attributes' => ['class' => ['button', 'button--primary']],
      '#weight' => -10,
    ];
    return $build;
  }

}
