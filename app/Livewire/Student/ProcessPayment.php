<?php

namespace App\Livewire\Student;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Payment;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Paypack\Paypack;

class ProcessPayment extends Component
{
    public $enrollmentId;
    public $enrollment;
    public $course;
    public $phone;
    public $processing = false;

    public function mount($enrollmentId)
    {
        $this->enrollmentId = $enrollmentId;
        $this->enrollment = Enrollment::with('course')->findOrFail($enrollmentId);
        $this->course = $this->enrollment->course;

        // Verify this enrollment belongs to the current user
        if ($this->enrollment->student_id !== Auth::id()) {
            abort(403);
        }
    }

    public function processPayment()
    {
        $this->validate([
            'phone' => ['required', 'regex:/^(078|079|072|073)\d{7}$/'],
        ], [
            'phone.required' => 'Phone number is required',
            'phone.regex' => 'Please enter a valid Rwanda phone number (078xxxxxxx)',
        ]);

        $this->processing = true;

        try {
            // Initialize Paypack
            $paypack = new Paypack();
            $paypack->config([
                'client_id' => env('PAYPACK_CLIENT_ID'),
                'client_secret' => env('PAYPACK_CLIENT_SECRET'),
            ]);

            // Convert price to RWF (Rwanda Francs)
            // Assuming 1 USD = 1300 RWF (adjust based on current rate)
            $amountInRWF = $this->course->price * 1300;
            
            // Ensure minimum amount is 100 RWF
            if ($amountInRWF < 100) {
                $amountInRWF = 100;
            }

            // Initiate cash-in
            $cashin = $paypack->Cashin([
                'phone' => $this->phone,
                'amount' => (string) round($amountInRWF),
            ]);

            // Update payment record with Paypack reference
            $payment = Payment::where('enrollment_id', $this->enrollmentId)->first();
            
            if ($payment) {
                $payment->update([
                    'transaction_ref' => $cashin['ref'] ?? null,
                    'status' => 'processing',
                    'payment_method' => 'momo',
                ]);
            }

            session()->flash('message', 'Payment initiated! Please check your phone to complete the payment.');
            
            // Redirect to waiting page
            return redirect()->route('student.payment.waiting', $this->enrollmentId);

        } catch (\Exception $e) {
            $this->processing = false;
            session()->flash('error', 'Payment failed: ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.student.process-payment');
    }
}
