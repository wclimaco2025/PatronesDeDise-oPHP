<?php
namespace  Climaco\Guiaejercicios\ejercicio1\Interfaces;
require_once __DIR__ . '/../../../vendor\autoload.php';

 interface IMoves {
     public function attackt();
     public function defense();
     public function moveFordward();
     public function moveBack();
     public function moveLeft();
     public function moveRight();
 }
?>