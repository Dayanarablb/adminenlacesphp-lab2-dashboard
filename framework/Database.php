<?php

/**
 * Clase Database (PDO) para la práctica.
 * - query(): prepara y ejecuta consultas con parámetros.
 * - get(): trae MUCHAS filas (fetchAll).
 * - first(): trae UNA fila (fetch).
 * - firstOrFail(): trae UNA fila o detiene el script.
 */
class Database
{
    private PDO $connection;
    private PDOStatement $statement;

    public function __construct()
    {
        $dsn = "mysql:host=localhost;dbname=bd_web;charset=utf8mb4";
        $user = "root";
        $password = "";

        $this->connection = new PDO($dsn, $user, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ]);
    }

    /**
     * Prepara y ejecuta una consulta.
     */
    public function query(string $sql, array $params = []): self
    {
        $this->statement = $this->connection->prepare($sql);
        $this->statement->execute($params);
        return $this;
    }

    /**
     * Trae MUCHAS filas (lista).
     */
    public function get(): array
    {
        return $this->statement->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Trae UNA fila o false.
     */
    public function first(): array|false
    {
        return $this->statement->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Trae UNA fila o detiene el script.
     */
    public function firstOrFail(string $message = 'Registro no encontrado.'): array
    {
        $row = $this->first();
        if ($row === false) {
            http_response_code(404);
            die($message);
        }
        return $row;
    }
}
