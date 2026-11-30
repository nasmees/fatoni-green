<?php
namespace App\Models;

use App\Core\Model;

class AdminLog extends Model
{
    protected string $table = 'admin_logs';
    protected array $fillable = ['admin_id', 'action', 'target_type', 'target_id', 'note', 'ip'];

    public static function log(?int $adminId, string $action, ?string $targetType = null, ?int $targetId = null, ?string $note = null): void
    {
        try {
            $model = new self();
            $model->create([
                'admin_id' => $adminId ?? 0,
                'action' => $action,
                'target_type' => $targetType,
                'target_id' => $targetId,
                'note' => $note,
                'ip' => $_SERVER['REMOTE_ADDR'] ?? null,
            ]);
        } catch (\Throwable $e) {
            // logging ต้องไม่ทำให้ request หลักพัง
        }
    }
}
