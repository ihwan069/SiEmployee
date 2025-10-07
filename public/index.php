<?php

if (!session_id()) session_start();

require_once __DIR__ . '/../vendor/autoload.php';

require_once "../app/init.php";

$app = new App;
