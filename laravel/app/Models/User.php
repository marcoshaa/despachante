<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'phone', 'document',
        'role', 'active', 'balance', 'password',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'active'            => 'boolean',
        ];
    }

    // --- Relacionamentos ---

    public function consultas()
    {
        return $this->hasMany(Consulta::class);
    }

    public function creditTransactions()
    {
        return $this->hasMany(CreditTransaction::class);
    }

    // --- Helpers ---

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function hasBalance(int $amount): bool
    {
        return $this->balance >= $amount;
    }

    /**
     * Debita créditos e registra a transação.
     * Lança exceção se saldo insuficiente.
     */
    public function debitCredits(int $amount, string $description, ?string $reference = null): CreditTransaction
    {
        if (!$this->hasBalance($amount)) {
            throw new \RuntimeException('Saldo insuficiente.');
        }

        $this->decrement('balance', $amount);
        $this->refresh();

        return $this->creditTransactions()->create([
            'type'          => 'debit',
            'amount'        => $amount,
            'balance_after' => $this->balance,
            'description'   => $description,
            'reference'     => $reference,
        ]);
    }

    /**
     * Adiciona créditos e registra a transação.
     */
    public function addCredits(int $amount, string $description, ?string $reference = null): CreditTransaction
    {
        $this->increment('balance', $amount);
        $this->refresh();

        return $this->creditTransactions()->create([
            'type'          => 'credit',
            'amount'        => $amount,
            'balance_after' => $this->balance,
            'description'   => $description,
            'reference'     => $reference,
        ]);
    }

    public function balanceFormatted(): string
    {
        return 'R$ ' . number_format($this->balance / 100, 2, ',', '.');
    }
}
