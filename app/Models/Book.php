<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'author', 'status', 'user_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Eloquent accessor for human-readable status
    public function getStatusTextAttribute()
    {
        return ucfirst($this->status); // "reading" => "Reading"
    }
}
