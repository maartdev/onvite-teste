<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sugestao extends Model
{
    use HasFactory;

    protected $table = 'sugestoes';

    protected $fillable = [
        'pedido_id',
        'creditos',
        'status',
        'meta',
        'preco',
        'prazo',
    ];

    protected $appends = [
        'apoiantes_total',
    ];

    protected $casts = [
        'creditos' => 'decimal:2',
        'preco' => 'decimal:2',
        'prazo' => 'datetime',
        'data_publicacao' => 'datetime',
        'liberada_em' => 'datetime',
    ];

    public function pedido()
    {
        return $this->belongsTo(Pedido::class);
    }

    public function curtidas()
    {
        return $this->hasMany(Curtida::class);
    }

    public function depositos()
    {
        return $this->hasMany(Deposito::class);
    }

    public function apoiantes(): int
    {
        return $this->depositos()->distinct()->count('cliente_id');
    }

    public function metaAtingida(): bool
    {
        if ($this->meta === null) {
            return false;
        }

        return $this->apoiantes() >= $this->meta;
    }

    public function liberarMeta(): bool
    {
        if ($this->liberada_em === null && $this->metaAtingida()) {
            $this->liberada_em = now();
            $this->save();
        }

        return $this->liberada_em !== null;
    }

    /**
     * Publica a sugestão com a meta de apoiadores e o preço definidos pelo administrador.
     */
    public function aprovar(int $meta, float $preco): void
    {
        $this->meta = $meta;
        $this->preco = $preco;
        $this->status = 'aprovada';
        $this->prazo = now()->addDays(30);
        $this->data_publicacao = now();
        $this->save();
    }

    public function negar(): void
    {
        $this->status = 'negada';
        $this->save();
    }

    public static function criarComCreditos(int $pedidoId, float $valorPedido): self
    {
        return self::create([
            'pedido_id' => $pedidoId,
            'creditos' => $valorPedido * 5,
            'status' => 'pendente',
        ]);
    }

    protected function apoiantesTotal(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->apoiantes(),
        );
    }

    public function percentualMeta(): float
    {
        if ($this->meta === null || $this->meta == 0) {
            return 0;
        }

        return $this->apoiantes() / $this->meta * 100;

    }

    public function diasRestantes(): int
    {
        if ($this->prazo === null) {
            return 0;
        }

        // early
        return max(0, (int) ceil(now()->floatDiffInDays($this->prazo, false))); // ceil retorna um arredondamento decimal

    }
}
