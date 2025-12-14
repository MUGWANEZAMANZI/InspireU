# Paypack Payment Integration - Setup Guide

## 🚀 Installation Complete

The Paypack payment system has been integrated into InspireU LMS with automatic status updates.

## 📋 What's Been Implemented

### 1. **Payment Processing Component** (`ProcessPayment.php`)
- Handles Mobile Money (MTN/Airtel) payments
- Validates Rwanda phone numbers (078/079/072/073)
- Integrates with Paypack Cashin API
- Creates payment records with transaction references

### 2. **Automatic Payment Status Updates** (`UpdatePaymentStatus.php`)
- Command: `php artisan payments:update-status`
- Runs every minute automatically via Laravel Scheduler
- Fetches Paypack events and matches with pending payments
- Updates payment status: `pending` → `processing` → `successful` or `failed`
- Automatically activates enrollment when payment is successful

### 3. **Database Changes**
- Added `transaction_ref` column to store Paypack reference
- Added `payment_details` column to store full transaction data
- Updated status enum: `pending`, `processing`, `successful`, `failed`, `refunded`

## ⚙️ Configuration

### Step 1: Add Paypack Credentials to `.env`

```env
PAYPACK_CLIENT_ID=your_client_id_here
PAYPACK_CLIENT_SECRET=your_client_secret_here
```

### Step 2: Start Laravel Scheduler

For the automatic payment updates to work, you need to run the scheduler:

**On Windows (Development):**
```bash
php artisan schedule:work
```

**On Linux/Production (Add to crontab):**
```bash
* * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
```

### Step 3: Test Manually (Optional)

```bash
php artisan payments:update-status
```

## 🔄 Payment Flow

1. **Student enrolls in paid course**
   - Enrollment created with status: `pending`
   - Payment record created with status: `pending`
   - Redirected to payment page

2. **Student enters phone number and clicks "Pay Now"**
   - Paypack Cashin API called
   - Payment status updated to: `processing`
   - Transaction reference saved
   - Student receives USSD prompt on phone

3. **Student completes payment on phone**
   - Student enters Mobile Money PIN
   - Payment processed by Paypack

4. **Automatic Status Update (Every Minute)**
   - Scheduler runs `payments:update-status` command
   - Fetches events from Paypack API
   - Matches transaction references
   - Updates payment status to `successful` or `failed`
   - If successful, activates enrollment

5. **Student can access course**
   - Enrollment status: `active`
   - Can view course content

## 📱 Phone Number Validation

Accepts Rwanda mobile numbers:
- MTN: `078xxxxxxx` or `079xxxxxxx`
- Airtel: `073xxxxxxx` or `072xxxxxxx`

## 🔍 Monitoring Payments

### Check Payment Status in Database
```sql
SELECT id, amount, status, transaction_ref, created_at 
FROM payments 
WHERE status IN ('pending', 'processing');
```

### View Recent Payment Updates
Check logs after running the command:
```bash
php artisan payments:update-status
```

Output example:
```
Checking Paypack for payment updates...
Found 3 pending payments.
✓ Payment #5 marked as successful - Enrollment activated
✗ Payment #6 marked as failed
Updated 2 payment(s).
```

## 🎯 Testing

### Test Payment Flow:
1. Login as a student
2. Navigate to a paid course
3. Click "Enroll Now"
4. Enter phone number: `078xxxxxxx`
5. Click "Pay Now"
6. Check your phone for USSD prompt
7. Complete payment with Mobile Money PIN
8. Wait 1 minute for automatic update
9. Check enrollment status in database

### Manual Testing:
```bash
# Run scheduler once
php artisan payments:update-status

# Check payment status
php artisan tinker
>>> App\Models\Payment::latest()->first()
```

## 📊 Paypack Event Structure

Events fetched from Paypack API:
```json
{
  "transactions": [
    {
      "event_id": "bf76c3a8-cafe-11ec-9478-dead2ba023b5",
      "event_kind": "transaction:processed",
      "data": {
        "ref": "ajsfh44w3j-4h4r-28438-efnef-e9f44a5b4c2d",
        "kind": "CASHIN",
        "client": "078xxxxxxx",
        "amount": 100,
        "status": "successful",
        "created_at": "2022-05-03T16:27:01Z",
        "processed_at": "2022-05-03T16:33:22Z"
      }
    }
  ]
}
```

## 🐛 Troubleshooting

### Payment not updating?
1. Ensure scheduler is running: `php artisan schedule:work`
2. Check Paypack credentials in `.env`
3. Run manual update: `php artisan payments:update-status`
4. Check Laravel logs: `storage/logs/laravel.log`

### "Payment failed" message?
1. Verify phone number format
2. Check Paypack API credentials
3. Ensure sufficient Mobile Money balance
4. Check if Paypack service is operational

## 🔐 Security Notes

- Never commit `.env` file with real credentials
- Transaction references are unique
- Payment details are stored as JSON for audit trail
- All routes are protected with authentication middleware

## 📝 Files Created/Modified

✅ `app/Livewire/Student/ProcessPayment.php`
✅ `resources/views/livewire/student/process-payment.blade.php`
✅ `app/Console/Commands/UpdatePaymentStatus.php`
✅ `routes/console.php` (scheduler configured)
✅ `routes/web.php` (payment route added)
✅ `database/migrations/2024_01_11_000000_create_payments_table.php` (updated)

## ✨ Ready to Use!

Your Paypack integration is complete and ready for production. Just add your credentials and start the scheduler!
