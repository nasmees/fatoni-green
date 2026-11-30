<?php
namespace App\Models;

use App\Core\Model;

class User extends Model
{
    protected string $table = 'users';
    protected array $fillable = ['username', 'password_hash', 'name', 'email', 'phone', 'role', 'status', 'avatar', 'last_login_at'];

    public function findByUsername(string $username): ?array
    {
        return $this->db->fetchOne('SELECT * FROM users WHERE username = ?', [$username]);
    }

    public function findByEmail(string $email): ?array
    {
        return $this->db->fetchOne('SELECT * FROM users WHERE email = ?', [$email]);
    }

    public function usernameExists(string $username, int $exceptId = 0): bool
    {
        $row = $this->db->fetchOne('SELECT id FROM users WHERE username = ? AND id != ?', [$username, $exceptId]);
        return $row !== null;
    }

    public function emailExists(string $email, int $exceptId = 0): bool
    {
        $row = $this->db->fetchOne('SELECT id FROM users WHERE email = ? AND email != \'\' AND id != ?', [$email, $exceptId]);
        return $row !== null;
    }

    public function touchLogin(int $id): void
    {
        $this->db->update($this->table, [
            'last_login_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ], 'id = ?', [$id]);
    }
}
