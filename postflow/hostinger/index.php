<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// The app lives in the "postflow" folder next to the website folder (outside the public web root).
$base = null;
for ($dir = __DIR__, $i = 0; $i < 6; $i++, $dir = dirname($dir)) {
    if (is_file($dir.'/postflow/vendor/autoload.php')) {
        $base = $dir.'/postflow';
        break;
    }
}
if ($base === null) {
    http_response_code(500);
    exit('PostFlow: dossier "postflow" introuvable. Il doit etre a cote du dossier "domains" (voir LISEZ-MOI.txt).');
}

if (file_exists($maintenance = $base.'/storage/framework/maintenance.php')) {
    require $maintenance;
}

require $base.'/vendor/autoload.php';

$app = require_once $base.'/bootstrap/app.php';
$app->usePublicPath(__DIR__);

$app->handleRequest(Request::capture());
