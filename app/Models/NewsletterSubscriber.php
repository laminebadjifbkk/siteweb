<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class NewsletterSubscriber extends Model
{
    protected $fillable = [
        'email',
        'status',
        'consent_at',
        'confirmed_at',
        'unsubscribed_at',
        'confirmation_token_hash',
        'unsubscribe_token_hash',
        'source',
    ];

    protected function casts(): array
    {
        return [
            'consent_at' => 'datetime',
            'confirmed_at' => 'datetime',
            'unsubscribed_at' => 'datetime',
        ];
    }

    public function recipients(): HasMany
    {
        return $this->hasMany(NewsletterRecipient::class, 'subscriber_id');
    }

    public function isConfirmed(): bool
    {
        return $this->status === 'confirmed'
            && $this->confirmed_at !== null
            && $this->unsubscribed_at === null;
    }

    /**
     * Générer le jeton stable de désinscription.
     * La clé APP_KEY garantit qu'il n'est pas prévisible.
     */
    public function unsubscribeToken(): string
    {
        return hash_hmac(
            'sha256',
            'newsletter-unsubscribe:' . $this->getKey(),
            (string) config('app.key')
        );
    }
}
