<?php

namespace App\Console\Commands;

use App\Models\Payment;
use Illuminate\Console\Command;
use Paypack\Paypack;

class UpdatePaymentStatus extends Command
{
    protected $signature = 'payments:update-status';
    protected $description = 'Update pending payment statuses from Paypack';

    public function handle()
    {
        $this->info('Checking Paypack for payment updates...');

        try {
            // Initialize Paypack
            $paypack = new Paypack();
            $paypack->config([
                'client_id' => env('PAYPACK_CLIENT_ID'),
                'client_secret' => env('PAYPACK_CLIENT_SECRET'),
            ]);

            // Get pending payments from database
            $pendingPayments = Payment::whereIn('status', ['pending', 'processing'])
                ->whereNotNull('transaction_ref')
                ->get();

            if ($pendingPayments->isEmpty()) {
                $this->info('No pending payments to update.');
                return 0;
            }

            $this->info('Found ' . $pendingPayments->count() . ' pending payments.');

            // Fetch recent events from Paypack
            $events = $paypack->Events([
                'limit' => '100',
                'offset' => '0'
            ]);

            if (!isset($events['transactions']) || empty($events['transactions'])) {
                $this->info('No transactions found in Paypack events.');
                return 0;
            }

            $updated = 0;

            // Match pending payments with Paypack events
            foreach ($pendingPayments as $payment) {
                foreach ($events['transactions'] as $transaction) {
                    // Check if transaction matches payment reference
                    if (isset($transaction['data']['ref']) && 
                        $transaction['data']['ref'] === $payment->transaction_ref) {
                        
                        $status = $transaction['data']['status'] ?? 'pending';
                        
                        // Update payment status
                        $payment->update([
                            'status' => $status,
                            'payment_details' => json_encode($transaction['data']),
                        ]);

                        // If payment is successful, update enrollment
                        if ($status === 'successful') {
                            $enrollment = $payment->enrollment;
                            if ($enrollment) {
                                $enrollment->update([
                                    'status' => 'active',
                                    'enrolled_at' => now(),
                                ]);
                                $this->info("✓ Payment #{$payment->id} marked as successful - Enrollment activated");
                            }
                        } elseif ($status === 'failed') {
                            $this->warn("✗ Payment #{$payment->id} marked as failed");
                        }

                        $updated++;
                        break;
                    }
                }
            }

            $this->info("Updated {$updated} payment(s).");
            return 0;

        } catch (\Exception $e) {
            $this->error('Error updating payments: ' . $e->getMessage());
            return 1;
        }
    }
}
