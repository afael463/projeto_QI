<?php
class Conexao
{
    private $servidor  = "localhost";
    private $usuario = "root";
    private $password = "";
    private $database = "noteday";
    private $mysqli;


    public function __construct()
    {

        $this->mysqli = new mysqli(
            $this->servidor,
            $this->usuario,
            $this->password,
            $this->database
        );
    }


    public function getMysqli()
    {
        return $this->mysqli;
    }
}
