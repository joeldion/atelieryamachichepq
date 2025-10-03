<?php 
$file_names = [
    'register',
    'walkers'
];
array_walk( $file_names, function( $file_name ) {
    require_once( __DIR__ . '/' . $file_name . '.php' );
});