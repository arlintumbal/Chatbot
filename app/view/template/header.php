<?php
?><!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= isset($title) ? $title : 'RS Advent App'; ?></title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/bootstrap.min.css">
  <style>
    :root{ --green:#0f5132; --green-2:#198754; }
    body{font-family: Arial, Helvetica, sans-serif; background:#f8f9fa;}
    .sidebar{min-width:220px; background:var(--green); color:#fff;}
    .sidebar a{display:block; color:#fff; padding:12px 14px; text-decoration:none; border-radius:8px; margin:6px 8px;}
    .sidebar a:hover{background:var(--green-2);}
    .app-header{background:#fff; border-bottom:1px solid #e5e5e5;}
    .badge-status{border-radius: 20px; padding: 6px 10px;}
  </style>
</head>
<body>
