<?php
declare(strict_types=1);

function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $c = config('db');
        $dsn = "mysql:host={$c['host']};port={$c['port']};dbname={$c['name']};charset=utf8mb4";
        $pdo = new PDO($dsn, $c['user'], $c['pass'], [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,   // prepared statement asli di sisi server
            PDO::ATTR_STRINGIFY_FETCHES  => false,
        ]);
    }
    return $pdo;
}

/** Jalankan query berparameter. Integer di-bind sebagai INT (penting untuk LIMIT/OFFSET). */
function db_run(string $sql, array $params = []): PDOStatement
{
    $st = db()->prepare($sql);
    $i = 1;
    foreach ($params as $p) {
        $type = is_int($p) ? PDO::PARAM_INT : (is_null($p) ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $st->bindValue($i++, $p, $type);
    }
    $st->execute();
    return $st;
}
function db_all(string $sql, array $params = []): array { return db_run($sql, $params)->fetchAll(); }
function db_one(string $sql, array $params = []): ?array { $r = db_run($sql, $params)->fetch(); return $r === false ? null : $r; }
function db_val(string $sql, array $params = []) { $r = db_run($sql, $params)->fetchColumn(); return $r === false ? null : $r; }
function db_exec(string $sql, array $params = []): int { return db_run($sql, $params)->rowCount(); }
function db_insert_id(): int { return (int) db()->lastInsertId(); }
