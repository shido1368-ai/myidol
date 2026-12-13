<?php
declare(strict_types=1);

use MyIdol\Support\Environment;

require_once __DIR__ . '/Support/Environment.php';
require_once __DIR__ . '/Database/Connection.php';

Environment::load(dirname(__DIR__) . '/.env');
