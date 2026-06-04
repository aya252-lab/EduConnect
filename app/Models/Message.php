<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $fillable = [
        'from_user_id', 
        'to_user_id', 
        'contenu', 
        'lu'
    ];

    public function expediteur()
    {
        return $this->belongsTo(User::class, 'from_user_id');
    }

    public function destinataire()
    {
        return $this->belongsTo(User::class, 'to_user_id');
    }

    
public function messagesEnvoyes()
{
    return $this->hasMany(Message::class, 'from_user_id');
}

public function messagesRecus()
{
    return $this->hasMany(Message::class, 'to_user_id');
}
}