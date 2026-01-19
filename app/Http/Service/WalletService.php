
namespace App\Http\Service;

use App\Models\Customer;
use App\Models\Wallet;
use Illuminate\Support\Facades\DB;
use Exception;

class WalletService
{
    /**
     * Clean Code:
     * لم نعد بحاجة لـ firstOrCreate لأننا واثقون من وجود المحفظة (بفضل الـ Observer).
     */
    public function getWalletBalance(Customer $customer)
    {
        // استخدام العلاقة مباشرة هو الأسرع والأكثر نظافة
        return $customer->wallet ?? $this->createWalletFallback($customer);
    }

    public function getTransactions(string $customerId, $limit = 20)
    {
        // كود أنظف وأكثر مباشرة
        return Wallet::where('customer_id', $customerId)
            ->firstOrFail() // Fail إذا لم توجد (وهذا لا يجب أن يحدث)
            ->transactions()
            ->latest()
            ->paginate($limit);
    }

    public function deposit($customer, float $amount, string $description = null, $referenceType = null, $referenceId = null, $method = 'system')
    {
        return DB::transaction(function () use ($customer, $amount, $description, $referenceType, $referenceId, $method) {
            
            // قفل السجل مباشرة للتعديل (Pessimistic Locking)
            // بما أن المحفظة موجودة، لا داعي لخطوة الإنشاء المسبقة
            $wallet = Wallet::where('customer_id', $customer->id)
                ->lockForUpdate()
                ->firstOrFail();

            return $wallet->addBalance($amount, $description, $referenceType, $referenceId, $method);
        });
    }

    public function withdraw($customer, float $amount, string $description = null, $referenceType = null, $referenceId = null, $method = 'system')
    {
        return DB::transaction(function () use ($customer, $amount, $description, $referenceType, $referenceId, $method) {
            
            $wallet = Wallet::where('customer_id', $customer->id)
                ->lockForUpdate()
                ->firstOrFail();

            return $wallet->deductBalance($amount, $description, $referenceType, $referenceId, $method);
        });
    }

    public function payOrder($customer, float $amount, int $orderId)
    {
        return DB::transaction(function() use ($customer, $amount, $orderId) {
            
            $wallet = Wallet::where('customer_id', $customer->id)
                ->lockForUpdate()
                ->firstOrFail();
        
            return $wallet->payOrder($customer, $amount, $orderId);
        });
    }

    /**
     * Fallback method (اختياري)
     * في حال كان لديك عملاء قدامى ليس لديهم محفظة قبل تطبيق الـ Observer
     */
    private function createWalletFallback(Customer $customer)
    {
        return $customer->wallet()->create(['balance' => 0]);
    }
}