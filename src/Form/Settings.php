<?php

namespace Drupal\port_content\Form;

use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\State\State;
use Drupal\Core\Site\Settings as Dsettings;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Class Settings.
 *
   * @package Drupal\port_content\Form
 */
class Settings extends FormBase {

  /**
   * {@inheritdoc}
   */
  public function getFormId() {
    return 'port_content_settings';
  }

  /**
   * Drupal\Core\Config\ConfigFactoryInterface definition.
   *
   * @var \Drupal\Core\Config\ConfigFactoryInterface
   */
  protected $config;

  /**
   * Class constructor.
   */
  public function __construct(State $config_state) {
    $this->config = $config_state;
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container) {
    return new static(
      $container->get('state')
    );
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state) {
    // Added sites.php to get domains list.
    $config = $this->config;
    $file_public_path = DSettings::get('file_public_path');

    $form['settings'] = [
      '#type' => 'vertical_tabs',
    ];

    // Administer setting tab.
    $form['administer'] = [
      '#type' => 'details',
      '#title' => $this->t('Entity export settings'),
      '#group' => 'settings',
    ];
    $form['administer']['zipFilePath'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Entity export zipFile path'),
      '#default_value' => $config->get('port_content.zipFilePath'),
      '#description' => $this->t('Please enter the location where package in zip format will be created : @current_path', ['@current_path' => $file_public_path]),
    ];

    $form['administer']['exportUsers'] = [
      '#type' => 'checkbox',
      '#title' => $this->t('Export Users'),
      '#default_value' => $config->get('port_content.exportUsers'),
      '#description' => $this->t('If you export users that are referenced into any entity, then it will overwirte target environment users.'),
    ];
    $form['administer']['withoutReference'] = [
      '#type' => 'checkbox',
      '#title' => $this->t('Export entity without reference'),
      '#default_value' => $config->get('port_content.withoutReference'),
      '#description' => $this->t('Check if you want export entity without refernce entities.'),
    ];
    $form['administer']['submit'] = [
      '#type' => 'submit',
      '#value' => $this->t('Submit'),
    ];

    return $form;
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state) {
    $zipFilePath = $form_state->getValue('zipFilePath');
    $withoutReference = $form_state->getValue('withoutReference');
    $exportUsers = $form_state->getValue('exportUsers');
    try {
      $config = [
        'port_content.zipFilePath' => $zipFilePath,
        'port_content.withoutReference' => $withoutReference,
        'port_content.exportUsers' => $exportUsers,
      ];

      $this->config->setMultiple($config);
      \Drupal::messenger()->addMessage($this->t('Values successfully saved.'));
    }
    catch (\Exception $e) {
      \Drupal::messenger()->addError($e->getMessage());
    }

  }

}
