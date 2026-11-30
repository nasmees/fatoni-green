<?php
namespace App\Core;

abstract class Model
{
    /** @var Database */
    protected $db;
    protected string $table = '';
    protected array $fillable = [];
    protected string $primaryKey = 'id';
    /** @var bool สร้าง connection ใหม่ทุก model (true) หรือ share singleton (false) */
    protected bool $sharedDb = true;

    public function __construct()
    {
        $this->db = DatabaseManager::get();
    }

    /** @return array */
    public function all()
    {
        return $this->db->fetchAll("SELECT * FROM {$this->table}");
    }

    /** @return array|null */
    public function find($id)
    {
        return $this->db->fetchOne("SELECT * FROM {$this->table} WHERE {$this->primaryKey} = ?", [(int) $id]);
    }

    /** @return int */
    public function create(array $data)
    {
        $filtered = array_intersect_key($data, array_flip($this->fillable));
        return $this->db->insert($this->table, $filtered);
    }

    /** @return int */
    public function update($id, array $data)
    {
        $filtered = array_intersect_key($data, array_flip($this->fillable));
        return $this->db->update($this->table, $filtered, "{$this->primaryKey} = ?", [(int) $id]);
    }

    /** @return int */
    public function delete($id)
    {
        return $this->db->delete($this->table, "{$this->primaryKey} = ?", [(int) $id]);
    }

    /** @return int */
    public function count($where = '1=1', array $params = [])
    {
        $row = $this->db->fetchOne("SELECT COUNT(*) as cnt FROM {$this->table} WHERE {$where}", $params);
        return (int) ($row['cnt'] ?? 0);
    }

    /** @return array */
    public function where($where, array $params = [])
    {
        return $this->db->fetchAll("SELECT * FROM {$this->table} WHERE {$where}", $params);
    }

    /** @return Database */
    public function getDb()
    {
        return $this->db;
    }
}
