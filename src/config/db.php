<?php
  
  class db
  {
     private $dbHost ='localhost';
     private $dbUser = 'root';
     private $dbPass = '';
     private $dbName = 'bd_prueba';
     private $codificacion ="utf8";  // "ISO-8859-1";
     private $site_key ='AbCdE2023'; 
    


     //conexion
     public function conectDB()
    
     {
       $mysqlConnect = "mysql:host=$this->dbHost;dbname=$this->dbName";
       $dbConnecion = new PDO($mysqlConnect, $this->dbUser, $this->dbPass);
       $dbConnecion->exec("set names utf8");
       $dbConnecion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
       return $dbConnecion;
     }

/*  API key encryption */
     public function apiKey($session_uid)
     {
        $p_ymd = date("Ymd");  
        $p_h = date("H");
        // $pp = $p_ymd.'-'.$p_h;  // esta linea lo activa por hora
        $pp = $p_ymd;  // esta linea lo activa por hora
        $key=md5($pp.$session_uid);                                // $key=md5($this->site_key.$session_uid);
        return hash('sha256', $key.$_SERVER['REMOTE_ADDR']);       // return hash('sha256', $key.$_SERVER['REMOTE_ADDR']);      
     }
               

  }