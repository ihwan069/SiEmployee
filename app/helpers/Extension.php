<?php

function getFileIcon($extension)
{
  $icons = [
    'pdf' => 'bi-file-earmark-pdf-fill text-danger',
    'doc' => 'bi-file-earmark-word-fill text-primary',
    'docx' => 'bi-file-earmark-word-fill text-primary',
    'zip' => 'bi-file-earmark-zip-fill text-warning',
    'rar' => 'bi-file-earmark-zip-fill text-warning',
    'xls' => 'bi-file-earmark-excel-fill text-success',
    'xlsx' => 'bi-file-earmark-excel-fill text-success',
    'ppt' => 'bi-file-earmark-ppt-fill text-danger',
    'pptx' => 'bi-file-earmark-ppt-fill text-danger',
    'jpg' => 'bi-file-earmark-image-fill text-success',
    'jpeg' => 'bi-file-earmark-image-fill text-success',
    'png' => 'bi-file-earmark-image-fill text-success',
    'txt' => 'bi-file-earmark-text-fill text-secondary',
  ];

  return $icons[strtolower($extension)] ?? 'bi-file-earmark-fill text-secondary';
}

function formatFileSize($bytes)
{
  if ($bytes == 0) return '0 Bytes';

  $k = 1024;
  $sizes = ['Bytes', 'KB', 'MB', 'GB'];
  $i = floor(log($bytes) / log($k));

  return round($bytes / pow($k, $i), 2) . ' ' . $sizes[$i];
}
