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

require __DIR__.'/../public/index.php';
