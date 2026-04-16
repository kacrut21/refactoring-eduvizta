<?php
require __DIR__ . '/../../vendor/autoload.php';

echo class_exists('App\\Http\\Controllers\\IjazahMahasiswaController') ? "controller:yes\n" : "controller:no\n";
echo class_exists('App\\Services\\IjazahMahasiswaService') ? "service:yes\n" : "service:no\n";
