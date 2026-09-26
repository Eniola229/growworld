<?php

namespace App\Console\Commands;

use App\Models\Order;
use App\Models\Logged;
use App\Services\ProviderService;
use App\Services\WalletService;
use Illuminate\Console\Command;

class UpdateOrderStatuses extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'orders:update-statuses 
                            {--limit=50 : Maximum number of orders to check}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update statuses for pending and processing orders via ProviderService';

    protected ProviderService $providerService;

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct(ProviderService $providerService)
    {
        parent::__construct();
        $this->providerService = $providerService;
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $limit = $this->option('limit');
        
        $this->info('Starting order status update...');
        
        // Get pending and processing orders with API order IDs
        $orders = Order::whereIn('status', ['pending', 'processing'])
            ->whereNotNull('api_order_id')
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
        
        if ($orders->isEmpty()) {
            $this->info('No pending or processing orders found.');
            return 0;
        }
        
        $this->info("Found {$orders->count()} orders to check.");
        
        $updated = 0;
        $refunded = 0;
        $failed = 0;
        $unchanged = 0;
        
        $progressBar = $this->output->createProgressBar($orders->count());
        $progressBar->start();
        
        foreach ($orders as $order) {
            try {
                // Pass provider_id so we hit the right provider — same as OrderController
                $status = $this->providerService->getOrderStatus(
                    $order->api_order_id,
                    $order->provider_id
                );
                
                if (isset($status['status'])) {
                    $newStatus = $this->mapApiStatus($status['status']);
                    
                    if ($order->status !== $newStatus) {
                        $oldStatus = $order->status;

                        if ($this->shouldAutoRefund($oldStatus, $newStatus)) {
                            $this->processAutoRefund($order, $oldStatus, $newStatus);
                            $refunded++;
                            $progressBar->advance();
                            continue;
                        }

                        $order->update([
                            'status' => $newStatus,
                            'api_response' => json_encode($status),
                        ]);
                        
                        $this->logOrderAction(
                            'cron_status_update',
                            'CRON-' . $order->id,
                            0,
                            'success',
                            "Status updated via cron: {$oldStatus} → {$newStatus}",
                            [
                                'order_id' => $order->id,
                                'old_status' => $oldStatus,
                                'new_status' => $newStatus,
                            ],
                            $status,
                            null,
                            $order->user_id
                        );
                        
                        $updated++;
                    } else {
                        $unchanged++;
                    }
                } else {
                    $failed++;
                }
                
                // Small delay to avoid rate limiting
                usleep(200000); // 0.2 seconds
                
            } catch (\Exception $e) {
                $failed++;
                
                \Log::error('Cron status update failed for order ' . $order->id . ': ' . $e->getMessage());
                
                $this->logOrderAction(
                    'cron_status_update_failed',
                    'CRON-' . $order->id,
                    0,
                    'failed',
                    'Cron status update failed',
                    [
                        'order_id' => $order->id,
                        'api_order_id' => $order->api_order_id,
                    ],
                    null,
                    $e->getMessage(),
                    $order->user_id
                );
            }
            
            $progressBar->advance();
        }
        
        $progressBar->finish();
        $this->newLine(2);
        
        // Summary
        $this->info("Status update complete!");
        $this->table(
            ['Result', 'Count'],
            [
                ['Updated', $updated],
                ['Auto-Refunded (Cancelled)', $refunded],
                ['Unchanged', $unchanged],
                ['Failed', $failed],
                ['Total Checked', $orders->count()],
            ]
        );
        
        return 0;
    }

    /**
     * Same rule as OrderController: a pending/processing order that the
     * provider now reports as cancelled gets auto-refunded, not just
     * status-flipped.
     */
    protected function shouldAutoRefund($oldStatus, $newStatus): bool
    {
        return in_array($oldStatus, ['pending', 'processing']) && $newStatus === 'cancelled';
    }

    /**
     * Refund the user's wallet and mark the order cancelled — mirrors
     * OrderController::processAutoRefund exactly.
     */
    protected function processAutoRefund($order, $oldStatus, $newStatus)
    {
        try {
            $refundResult = WalletService::refund(
                $order->user,
                $order->charge,
                "Auto-refund for Order #" . substr($order->id, 0, 8) . " - Cancelled by provider",
                'AUTO-REFUND-' . $order->id
            );

            $order->update(['status' => 'cancelled']);

            $this->logOrderAction(
                'auto_refunded',
                'AUTO-REFUND-' . $order->id,
                $order->charge,
                'success',
                "Cron auto-refund: status changed from {$oldStatus} to cancelled",
                ['order_id' => $order->id, 'refund_amount' => $order->charge],
                $refundResult,
                null,
                $order->user_id
            );
        } catch (\Exception $e) {
            \Log::error('Auto-refund failed for order ' . $order->id . ': ' . $e->getMessage());

            $this->logOrderAction(
                'auto_refund_failed',
                'AUTO-REFUND-' . $order->id,
                $order->charge,
                'failed',
                'Cron auto-refund failed',
                ['order_id' => $order->id],
                null,
                $e->getMessage(),
                $order->user_id
            );
        }
    }

    /**
     * Map provider API status to our database status — identical map to
     * OrderController::mapApiStatus.
     */
    protected function mapApiStatus($apiStatus): string
    {
        return [
            'Pending'     => 'pending',
            'In progress' => 'processing',
            'Processing'  => 'processing',
            'Completed'   => 'completed',
            'Partial'     => 'partial',
            'Cancelled'   => 'cancelled',
            'Canceled'    => 'cancelled',
        ][$apiStatus] ?? strtolower($apiStatus);
    }

    /**
     * Log order-related actions to the Logged model
     */
    protected function logOrderAction(
        $method, 
        $reference, 
        $amount, 
        $status, 
        $description, 
        $requestData = [], 
        $responseData = null, 
        $errorMessage = null,
        $userId = null
    ) {
        try {
            Logged::create([
                'user_id' => $userId,
                'reference' => $reference,
                'type' => 'order',
                'method' => $method,
                'amount' => $amount,
                'status' => $status,
                'description' => $description,
                'request_data' => $requestData,
                'response_data' => $responseData,
                'error_message' => $errorMessage,
                'ip_address' => '127.0.0.1', // Cron job
            ]);
        } catch (\Exception $e) {
            \Log::error('Failed to log order action: ' . $e->getMessage());
        }
    }
}