<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Task extends Model
{
    use HasFactory;

    // ✅ Table name is 'tasks' by default, no need to set it manually

    // Fields we allow for mass assignment
    protected $fillable = [
        'title',
        'status',
        'user_id',
    ];

    // ✅ Define relationship with User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
