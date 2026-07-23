<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Produtos extends Model
{
    use HasFactory;
    
    protected $table = 'tbl_produtos'; 
    protected $primaryKey = "produto_id";
    protected $fillable = ["nome", "descricao", "preco", "quantidade_estoque"];
    protected $hidden = ["created_at", "updated_at"];

    public function scopeFiltrar($query, array $filtros)
    {
        return $query
            // Filtro por Nome
            ->when(!empty($filtros['name']), function ($q) use ($filtros) {
                $q->where('nome', 'LIKE', '%' . $filtros['name'] . '%');
            })
            // Filtro por Preço Mínimo
            ->when(isset($filtros['min_price']) && $filtros['min_price'] !== '', function ($q) use ($filtros) {
                $q->where('preco', '>=', (float)$filtros['min_price']);
            })
            // Filtro por Preço Máximo
            ->when(isset($filtros['max_price']) && $filtros['max_price'] !== '', function ($q) use ($filtros) {
                $q->where('preco', '<=', (float)$filtros['max_price']);
            })
            // Filtro por Estoque Mínimo
            ->when(isset($filtros['min_stock']) && $filtros['min_stock'] !== '', function ($q) use ($filtros) {
                $q->where('quantidade_estoque', '>=', (int)$filtros['min_stock']);
            });
    }
}
