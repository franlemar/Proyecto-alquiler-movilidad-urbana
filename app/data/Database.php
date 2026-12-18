<?php

namespace Dwes\AlquilerMovilidad\Data;
use PDO;
use PDOException;
const OPCIONES_DEFECTO = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Le indicamos que en caso de errores lance excepciones
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Configurar el modo de obtención de resultados (mediante arrays asociativos)
    PDO::ATTR_EMULATE_PREPARES   => false,                  // Desactiva las consultas preparadas emuladas, haciendo las consultas más seguras contra inyecciones SQL.
];

class Database{
    private $connection;

    public function __construct(string $dsn, string $usuario = 'root', string $password = '', array $opciones = OPCIONES_DEFECTO){
        try {
            $this->connection = new PDO($dsn, $usuario, $password, $opciones);
        } catch (PDOException $e) {
            echo 'Falló la conexión con la BDD: ' . $e->getMessage();
        }
    }

    public function executeQuery($sql, $params = []){
        $sentence = $this->connection->prepare($sql);
        $sentence->execute($params);

        return $sentence->fetchAll();
    }

    public function executeUpdate($sql, $params = []){
        $sentence = $this->connection->prepare($sql);
        if($sentence->execute($params)){
            return $sentence->rowCount();
        }
        return -1;
    }
    public function disconnect(){
        unset($this->connection);
    }

    public function getUltimoIdInsertado(): int
    {
        return (int) $this->connection->lastInsertId();
    }
}

