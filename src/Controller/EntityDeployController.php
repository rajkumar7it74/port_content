<?php

namespace Drupal\port_content\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\port_content\EntityCommonTrait;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;

/**
 * Controller to handle download request.
 */
class EntityDeployController extends ControllerBase {

  use EntityCommonTrait;

  /**
   * Start downloading using this method.
   *
   * @param string $package_id
   *   Package id.
   */
  public function download($package_id) {
    $this->setConfigZipPath();
    $zip_name = 'content-package_' . $package_id . '.zip';
    $zip_path = $this->getConfigZipPath() . '/' . $zip_name;

    if (!file_exists($zip_path)) {
      return ['#markup' => $this->t('No package found for download.')];
    }

    $response = new BinaryFileResponse($zip_path);
    $response->setContentDisposition(
      ResponseHeaderBag::DISPOSITION_ATTACHMENT,
      basename($zip_path)
    );

    return $response;
  }

}
