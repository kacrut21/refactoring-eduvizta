<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailKurikulum extends Model
{
    protected $table = 'detailkurikulum';
    protected $primaryKey = 'ID';
    public $timestamps = false;
    protected $guarded = [];

    public function scopeForKonversi($query, ?string $programId, ?string $prodiId, ?string $kurikulumId)
    {
        if ($programId !== null && $programId !== '') {
            $query->where('ProgramID', $programId);
        }

        if ($prodiId !== null && $prodiId !== '') {
            $query->where('ProdiID', $prodiId);
        }

        if ($kurikulumId !== null && $kurikulumId !== '') {
            $query->where('KurikulumID', $kurikulumId);
        }

        return $query;
    }

    public static function searchKonversiOptions(?string $programId, ?string $prodiId, ?string $kurikulumId, string $search = '', int $limit = 30, int $offset = 0)
    {
        $query = static::query()
            ->select('ID', 'MKKode', 'Nama', 'TotalSKS')
            ->forKonversi($programId, $prodiId, $kurikulumId);

        if ($search !== '') {
            $query->where(function ($builder) use ($search) {
                $builder->where('MKKode', 'like', '%' . $search . '%')
                    ->orWhere('Nama', 'like', '%' . $search . '%');
            });
        }

        $totalCount = (clone $query)->count();

        $items = $query->orderBy('MKKode', 'ASC')
            ->offset($offset)
            ->limit($limit)
            ->get();

        return [
            'total_count' => $totalCount,
            'items' => $items,
        ];
    }
}
