<?php
namespace App\Models;

use App\Core\Model;

class Contact extends Model
{
    protected string $table = 'contacts';
    protected array $fillable = ['name', 'email', 'phone', 'subject', 'message', 'status', 'ip'];
}
