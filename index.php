<?php

// For hosts where the site's folder can't point at public/: send everything there.
// The .htaccess beside this file does the same on Apache and keeps settings and code private.
$_SERVER['SCRIPT_FILENAME'] = __DIR__.'/public/index.php';
require __DIR__.'/public/index.php';
