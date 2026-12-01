
<?php

namespace App\Filters;

use App\Models\Order;
use Illuminate\Database\Eloquent\Builder;

class OrderQueryBuilder
{
    public const SORTABLE_COLUMNS = [
        'id', 'order_number', 'customer_name', 'city',
        'status', 'payment_method', 'total_amount', 'created_at'
    ];

    public static function build(array $filters): Builder
    {
        $sortBy = in_array($filters['sort_by'] ?? '', self::SORTABLE_COLUMNS, true)
            ? $filters['sort_by']
            : 'created_at';
        $sortDir = ($filters['sort_dir'] ?? 'desc') === 'asc' ? 'asc' : 'desc';

        return Order::query()
            ->select(['id', 'order_number', 'user_id', 'customer_name', 'city', 'status', 'payment_method', 'total_amount', 'created_at'])
            ->with(['user:id,name,email']) // Prevents N+1 queries
            ->when($filters['search'] ?? null, function (Builder $q, string $search) {
                $q->where(function (Builder $sub) use ($search) {
                    // Uses UNIQUE index on order_number or B-tree prefix on customer_name
                    $sub->where('order_number', 'like', "{$search}%")
                        ->orWhere('customer_name', 'like', "{$search}%");
                });
            })
            ->when($filters['status'] ?? null, fn(Builder $q, $v) => $q->where('status', $v))
            ->when($filters['payment_method'] ?? null, fn(Builder $q, $v) => $q->where('payment_method', $v))
            ->when($filters['city'] ?? null, fn(Builder $q, $v) => $q->where('city', $v))
            ->when($filters['date_from'] ?? null, fn(Builder $q, $v) => $q->where('created_at', '>=', $v . ' 00:00:00'))
            ->when($filters['date_to'] ?? null, fn(Builder $q, $v) => $q->where('created_at', '<=', $v . ' 23:59:59'))
            ->when($filters['amount_min'] ?? null, fn(Builder $q, $v) => $q->where('total_amount', '>=', $v))
            ->when($filters['amount_max'] ?? null, fn(Builder $q, $v) => $q->where('total_amount', '<=', $v))
            ->orderBy($sortBy, $sortDir)
            ->orderBy('id', $sortDir); // Deterministic tie-breaker for cursor pagination
    }
}
