<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\ApiClient;
use App\Models\Sale;
use App\Models\Order;
use App\Models\Stock;
use App\Models\Income;
use Carbon\Carbon;

class FetchAllApi extends Command
{
    protected $signature = 'api:fetch-all {--from= : dateFrom Y-m-d} {--to= : dateTo Y-m-d} {--limit=500}';
    protected $description = 'Fetch all endpoints and store into DB (handles pagination).';

    protected array $endpoints = [
        '/api/sales'   => Sale::class,
        '/api/orders'  => Order::class,
        '/api/stocks'  => Stock::class,
        '/api/incomes' => Income::class,
    ];

    public function handle(ApiClient $client)
    {
        $this->info('Starting fetch process...');

        // Default dates
        $defaultDateFrom = Carbon::now()->format('Y-m-d'); // today for stocks
        $defaultDateTo   = Carbon::now()->addDays(2)->format('Y-m-d'); // day after today

        $dateFrom = $this->option('from') ?: $defaultDateFrom;
        $dateTo   = $this->option('to') ?: $defaultDateTo;
        $limit    = min((int) $this->option('limit') ?: 500, 500);

        foreach ($this->endpoints as $path => $modelClass) {
            $this->line("Fetching: {$path}");
            $page = 1;
            $totalSaved = 0;

            while (true) {
                // Stocks endpoint requires specific date rules
                if ($path === '/api/stocks') {
                    $params = [
                        'page'     => $page,
                        'limit'    => 100,
                        'dateFrom' => $dateFrom,
                        'dateTo'   => $dateTo,
                        'key'      => env('API_KEY'),
                    ];
                    $headers = [
                        'Accept'          => '*/*',
                        'Accept-Encoding' => 'gzip, deflate, br',
                        'Connection'      => 'keep-alive',
                    ];
                } else {
                    $params = [
                        'page'     => $page,
                        'limit'    => $limit,
                        'dateFrom' => $dateFrom,
                        'dateTo'   => $dateTo,
                    ];
                    $headers = [];
                }

                try {
                    $res = $client->get($path, $params, $headers);
                } catch (\Exception $e) {
                    $this->error("Request error for {$path} page {$page}: " . $e->getMessage());
                    break;
                }

                $status = $res->getStatusCode();
                $body   = (string) $res->getBody();

                if ($status !== 200) {
                    $this->error("HTTP {$status} for {$path} page {$page} — saved raw response for debugging.");
                    try {
                        $modelClass::create([
                            'external_id' => null,
                            'payload'     => ['error' => $body, 'status' => $status],
                            'fetched_at'  => Carbon::now(),
                        ]);
                    } catch (\Throwable $ex) {
                        $this->error("Failed to write error payload: " . $ex->getMessage());
                    }
                    break;
                }

                $json = json_decode($body, true);
                if (!is_array($json)) {
                    $this->error("Invalid JSON for {$path} page {$page}");
                    break;
                }

                $items = $json['data'] ?? $json;

                if (empty($items)) {
                    $this->info("No more items for {$path} at page {$page}.");
                    break;
                }

                foreach ($items as $item) {
                    $externalId = null;
                    if (is_array($item)) {
                        foreach (['id','id_sku','orderId','nmId','saleId'] as $f) {
                            if (isset($item[$f])) {
                                $externalId = (string)$item[$f];
                                break;
                            }
                        }
                    }

                    try {
                        $modelClass::create([
                            'external_id' => $externalId,
                            'payload'     => $item,
                            'fetched_at'  => Carbon::now(),
                        ]);
                        $totalSaved++;
                    } catch (\Throwable $e) {
                        $this->error("DB save error for {$path}: " . $e->getMessage());
                    }
                }

                $this->info("Saved page {$page} (" . count($items) . " items) for {$path}.");

                if (count($items) < ($path === '/api/stocks' ? 100 : $limit)) {
                    break;
                }
                $page++;
            }

            $this->info("Finished {$path}. Total saved: {$totalSaved}");
        }

        $this->info('Done.');
        return 0;
    }
}
