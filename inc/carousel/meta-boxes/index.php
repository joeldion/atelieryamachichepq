<?php 
$files = [
    'info', 
];
array_walk( $files, function( $file ) {
    require_once( __DIR__ . '/' . $file . '.php' );
});