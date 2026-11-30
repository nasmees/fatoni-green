<?php
namespace App\Core;

class Database
{
    /** @var \PDO */
    private $pdo;

    public function __construct(array $config)
    {
        $path = $config['db_path'] ?? null;
        if (!$path) {
            throw new \InvalidArgumentException('Database path not configured');
        }
        if (!file_exists($path)) {
            $dir = dirname($path);
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            touch($path);
        }

        if (!extension_loaded('pdo_sqlite')) {
            throw new \RuntimeException('pdo_sqlite extension is required');
        }

        $this->pdo = new \PDO('sqlite:' . $path);
        $this->pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
        $this->pdo->setAttribute(\PDO::ATTR_DEFAULT_FETCH_MODE, \PDO::FETCH_ASSOC);
        $this->pdo->setAttribute(\PDO::ATTR_TIMEOUT, 5);
        $this->pdo->exec('PRAGMA foreign_keys = ON');
        try {
            $this->pdo->exec('PRAGMA journal_mode = WAL');
        } catch (\Throwable $e) {
            // ignore
        }
    }

    /** @return \PDO */
    public function getConnection()
    {
        return $this->pdo;
    }

    /** @return \PDOStatement */
    public function query($sql, array $params = [])
    {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    /** @return array */
    public function fetchAll($sql, array $params = [])
    {
        return $this->query($sql, $params)->fetchAll();
    }

    /** @return array|null */
    public function fetchOne($sql, array $params = [])
    {
        $result = $this->query($sql, $params)->fetch();
        return $result ?: null;
    }

    /** @return int */
    public function insert($table, array $data)
    {
        $fields = array_keys($data);
        $placeholders = array_fill(0, count($fields), '?');
        $sql = sprintf('INSERT INTO %s (%s) VALUES (%s)', $table, implode(', ', $fields), implode(', ', $placeholders));
        $this->query($sql, array_values($data));
        return (int) $this->pdo->lastInsertId();
    }

    /** @return int */
    public function update($table, array $data, $where, array $whereParams = [])
    {
        $fields = array_keys($data);
        $set = implode(', ', array_map(function ($f) {
            return "$f = ?";
        }, $fields));
        $sql = sprintf('UPDATE %s SET %s WHERE %s', $table, $set, $where);
        $this->query($sql, array_merge(array_values($data), $whereParams));
        return (int) $this->pdo->query('SELECT changes()')->fetchColumn();
    }

    /** @return int */
    public function delete($table, $where, array $params = [])
    {
        $sql = sprintf('DELETE FROM %s WHERE %s', $table, $where);
        $this->query($sql, $params);
        return (int) $this->pdo->query('SELECT changes()')->fetchColumn();
    }

    public function beginTransaction()
    {
        $this->pdo->beginTransaction();
    }

    public function commit()
    {
        $this->pdo->commit();
    }

    public function rollBack()
    {
        $this->pdo->rollBack();
    }

    /**
     * @return array{items: array, total: int, per_page: int, current_page: int, last_page: int}
     */
    public function paginate(string $sql, array $params = [], int $perPage = 20, int $page = 1): array
    {
        $page = max(1, $page);
        $perPage = max(1, $perPage);
        $offset = ($page - 1) * $perPage;

        $countSql = 'SELECT COUNT(*) as cnt FROM (' . $sql . ') as sub';
        $countStmt = $this->query($countSql, $params);
        $total = (int) ($countStmt->fetch()['cnt'] ?? 0);

        $items = $this->fetchAll($sql . ' LIMIT ' . $perPage . ' OFFSET ' . $offset, $params);

        return [
            'items' => $items,
            'total' => $total,
            'per_page' => $perPage,
            'current_page' => $page,
            'last_page' => (int) ceil($total / $perPage),
        ];
    }
}
