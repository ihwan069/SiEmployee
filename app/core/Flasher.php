<?php

class Flasher
{
  public static function setFlash($message, $action, $type)
  {
    $_SESSION['flash'] = [
      'message' => $message,
      'action' => $action,
      'type' => $type
    ];
  }

  public static function flash()
  {
    if (isset($_SESSION['flash'])) {

      $icons = [
        'success' => 'bi-check-circle-fill text-success',
        'danger'  => 'bi-x-circle-fill text-danger',
        'warning' => 'bi-exclamation-triangle-fill text-warning',
        'info'    => 'bi-info-circle-fill text-info'
      ];

      $type  = $_SESSION['flash']['type'];
      $icon  = $icons[$type] ?? 'bi-info-circle-fill text-secondary';

      echo '
      <div class="alert alert-' . $type . ' alert-dismissible fade show" role="alert">
                <i class="bi ' . $icon . ' me-2"></i>
                  <strong>' . $_SESSION['flash']['message'] . '</strong> ' . $_SESSION['flash']['action'] . '
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            ';

      unset($_SESSION['flash']);
    }
  }
}
