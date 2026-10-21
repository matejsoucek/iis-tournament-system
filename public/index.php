<?php

use App\Kernel;

$appDir = is_file(dirname(__DIR__).'/vendor/autoload_runtime.php')
    ? dirname(__DIR__)
    : dirname(__DIR__, 2).'/iis-app';

require_once $appDir.'/vendor/autoload_runtime.php';

return static function (array $context) {
    return new Kernel($context['APP_ENV'], (bool) $context['APP_DEBUG']);
};
