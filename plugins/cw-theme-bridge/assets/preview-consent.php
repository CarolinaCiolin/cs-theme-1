<?php
// Compatibility for cached 1.5.x pages. New pages load cw-interface.js directly.
header( 'Content-Type: application/javascript; charset=utf-8' );
header( 'X-Content-Type-Options: nosniff' );
readfile( __DIR__ . '/cw-interface.js' );
