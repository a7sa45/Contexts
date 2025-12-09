<?php

namespace App\Models;

use Conner\Likeable\Likeable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tweet extends Model
{
    use HasFactory, Likeable;

    protected $fillable = [
        'content',
        'user_id',
        'shortcut_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function comments()
    {
        return $this->hasMany(TweetComment::class);
    }

    public function retweets()
    {
        return $this->hasMany(Retweet::class);
    }

    public function retweetedBy($userId)
    {
        return $this->retweets()->where('user_id', $userId)->exists();
    }

    public function shortcut()
    {
        return $this->belongsTo(Shortcut::class);
    }
}
