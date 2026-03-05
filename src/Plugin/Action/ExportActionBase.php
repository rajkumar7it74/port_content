<?php

namespace Drupal\port_content\Plugin\Action;

use Drupal\Core\Action\ActionBase;
use Drupal\Core\Plugin\ContainerFactoryPluginInterface;
use Drupal\Core\Session\AccountInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Drupal\port_content\EntityCommonTrait;

/**
 * Content Export.
 *
 * @Action(
 *   id = "export_action_base",
 *   label = "Content Export",
 *   type = "node"
 * )
 */
class ExportActionBase extends ActionBase implements ContainerFactoryPluginInterface {

  use EntityCommonTrait;

  protected $zipName;

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container, array $configuration, $plugin_id, $plugin_definition) {
    return new static(
      $configuration,
      $plugin_id,
      $plugin_definition
    );
  }

  /**
   * {@inheritdoc}
   */
  public function executeMultiple(array $entities) {
    $batch = [
      'title' => $this->t('Node export'),
      'operations' => [['selective_node_export', [$entities]]],
      'finished' => 'sync_finish',
      'file' => \Drupal::service('extension.list.module')->getPath('port_content') . '/src/batchExport.inc',
    ];
    batch_set($batch);
  }

  /**
   * {@inheritdoc}
   */
  public function execute($entity = NULL) {
    $this->executeMultiple([$entity]);
  }

  /**
   * {@inheritdoc}
   */
  public function access($object, AccountInterface $account = NULL, $return_as_object = FALSE) {

    return $object->access('export', $account, $return_as_object);
  }

}
