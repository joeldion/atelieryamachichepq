<?php
/*
 * Includes
 */
$includes = [
    'meta-boxes/index',
];
foreach ( $includes as $inc ) {
    require_once( __DIR__ . '/' . $inc . '.php' );
}