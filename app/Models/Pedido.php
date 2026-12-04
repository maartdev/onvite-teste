<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    use HasFactory;

    protected $fillable = [
        'cliente_id',
        'titulo_ideia',
        'gola',
        'manga',
        'cor',
        'estilo',
        'estampa_img',
        'estampa_pos',
        'texto',
        'qntd',
        'observacao',
        'valor_pedido',
    ];

    private const TAXA_FIXA = 40.00;          // cobrada uma vez por pedido (preparo da arte)

    private const PRECO_BASE = 50.00;         // camiseta sem personalização

    private const ADICIONAL_ESTAMPA = 15.00;  // acréscimo por unidade, se houver estampa

    private const ADICIONAL_TEXTO = 5.00;     // acréscimo por unidade, se houver texto

    private const PISO_UNITARIO = 40.00;      // preço mínimo por unidade: abaixo dele o vendedor perde dinheiro

    // [quantidade mínima => desconto], do maior mínimo para o menor
    private const FAIXAS_DESCONTO = [
        100 => 0.15,
        30 => 0.10,
        10 => 0.05,
    ];

    public static function calcularValor(int $qntd, bool $temEstampa, bool $temTexto): float
    {
        $valorUnit = self::PRECO_BASE;

        if ($temEstampa) {
            $valorUnit += self::ADICIONAL_ESTAMPA;
        }

        if ($temTexto) {
            $valorUnit += self::ADICIONAL_TEXTO;
        }

        $descAplicado = 0;
        foreach (self::FAIXAS_DESCONTO as $minimo => $desconto) {
            if ($qntd >= $minimo) {
                $descAplicado = $desconto;
                break;
            }
        }

        $valorUnit *= (1 - $descAplicado);
        $valorUnit = max($valorUnit, self::PISO_UNITARIO);

        $valorTotal = self::TAXA_FIXA + ($qntd * $valorUnit);

        return round($valorTotal, 2);
    }

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }
}
