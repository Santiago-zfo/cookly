<?php
/**
 * app/Models/PdoRepository.php
 * Base compartida para repositorios que usan PDO.
 */
abstract class PdoRepository
{
    protected PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? Database::connection();
    }
}
