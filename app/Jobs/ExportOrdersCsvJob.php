<?php 
namespace App\Jobs;

use App\Filters\OrderQueryBuilder;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class ExportOrdersCsvJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public array $filters,
        public string $filePath,
        public int $userId
    ) {}

    public function handle(): void
    {
        Storage::disk('local')->makeDirectory('exports');
        $fullPath = Storage::disk('local')->path($this->filePath);

        $handle = fopen($fullPath, 'w');
        fputcsv($handle, ['Order Number', 'Customer', 'City', 'Status', 'Payment', 'Amount', 'Created At']);

        // cursor() streams 1 row at a time from MySQL without loading 200k models into RAM
        foreach (OrderQueryBuilder::build($this->filters)->cursor() as $order) {
            fputcsv($handle, [
                $order->order_number,
                $order->customer_name,
                $order->city,
                $order->status,
                $order->payment_method,
                $order->total_amount,
                $order->created_at->toDateTimeString(),
            ]);
        }

        fclose($handle);
    }
}
