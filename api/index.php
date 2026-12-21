<?php

/*
 | Vercel entry point. The bundled SQLite database is read-only in the
 | deployment, so each server instance works on its own copy in /tmp.
 | That is what makes the public admin demo safe: edits reset on their own.
 */
$db = '/tmp/clinic-finder.sqlite';
if (! file_exists($db)) {
    copy(__DIR__.'/../database/clinic-finder.sqlite', $db);
}

// The function lives at /api/index.php, which would make Laravel treat
// "/api" as the app's base path and break the /api/* routes.
$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['PHP_SELF'] = '/index.php';
$_SERVER['SCRIPT_FILENAME'] = __DIR__.'/../public/index.php';

require __DIR__.'/../public/index.php';
