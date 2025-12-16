<?php

class Conexion extends PDO {
   public function __construct() {
      parent::__construct('mysql:host=localhost;dbname=softtv', 'root', '');
      $this->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
   }
}