import React, { useState, useEffect } from 'react';
import api from '../api';
import { useToast } from '../hooks/use-toast';
import { Card, CardHeader, CardTitle, CardContent } from '../components/ui/card';
import { Button } from '../components/ui/button';
import { Input } from '../components/ui/input';
import { Label } from '../components/ui/label';

export default function FinancialViews() {
  const { toast } = useToast();

  // ================= STATE =================
  const [wallet, setWallet] = useState({ balance: 0 });
  const [transactions, setTransactions] = useState([]);
  const [loading, setLoading] = useState(true);

  const [depositAmount, setDepositAmount] = useState('');
  const [isDepositing, setIsDepositing] = useState(false);

  const [withdrawAmount, setWithdrawAmount] = useState('');
  const [isWithdrawing, setIsWithdrawing] = useState(false);

  // ================= EFFECTS =================
  useEffect(() => {
    fetchWalletData();
  }, []);

  // ================= FETCH DATA =================
  const fetchWalletData = async () => {
    setLoading(true);
    try {
      // Endpoint لجلب بيانات المحفظة وحركاتها (تتوافق مع WalletController)
      const response = await api.get('/customer/wallet');
      // افتراض أن الرد يأتي مغلفاً بـ data بناءً على Resources Laravel
      const data = response.data.data;
      setWallet(data.wallet || { balance: 0 });
      setTransactions(data.transactions || []);
    } catch (error) {
      console.error('فشل في جلب بيانات المحفظة', error);
      toast({
        variant: "destructive",
        title: 'خطأ في الاتصال',
        description: 'لم نتمكن من جلب بيانات المحفظة.',
      });
    } finally {
      setLoading(false);
    }
  };

  // ================= HANDLERS =================
  const handleDeposit = async (e) => {
    e.preventDefault();
    if (!depositAmount || depositAmount <= 0) return;

    setIsDepositing(true);
    try {
      // تتوافق مع DepositRequest (توقع وجود amount كرقم)
      await api.post('/customer/wallet/deposit', { amount: parseFloat(depositAmount) });

      toast({
        title: 'عملية ناجحة',
        description: 'تم تقديم طلب الإيداع بنجاح.',
      });

      setDepositAmount('');
      fetchWalletData(); // تحديث الرصيد والسجل بعد العملية
    } catch (error) {
      toast({
        variant: "destructive",
        title: 'فشل الإيداع',
        description: error.message || 'يرجى التحقق من القيمة المدخلة.',
      });
    } finally {
      setIsDepositing(false);
    }
  };

  const handleWithdraw = async (e) => {
    e.preventDefault();
    if (!withdrawAmount || withdrawAmount <= 0) return;

    setIsWithdrawing(true);
    try {
      // تتوافق مع WithdrawRequest
      await api.post('/customer/wallet/withdraw', { amount: parseFloat(withdrawAmount) });

      toast({
        title: 'عملية ناجحة',
        description: 'تم تقديم طلب السحب بنجاح بانتظار الموافقة.',
      });

      setWithdrawAmount('');
      fetchWalletData(); // تحديث الرصيد والسجل
    } catch (error) {
      toast({
        variant: "destructive",
        title: 'فشل السحب',
        description: error.message || 'الرصيد غير كافٍ أو القيمة غير صالحة.',
      });
    } finally {
      setIsWithdrawing(false);
    }
  };

  // ================= RENDER =================
  if (loading) {
    return <div className="p-8 text-center text-gray-500">جاري تحميل بيانات المحفظة...</div>;
  }

  return (
    <div className="space-y-6">
      {/* ---------------- بطاقة الرصيد ---------------- */}
      <Card className="bg-blue-50 border-blue-200">
        <CardHeader>
          <CardTitle className="text-blue-800">الرصيد المتاح</CardTitle>
        </CardHeader>
        <CardContent>
          <p className="text-4xl font-bold text-blue-900">{wallet.balance} <span className="text-xl">ر.س</span></p>
        </CardContent>
      </Card>

      <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
        {/* ---------------- نموذج الإيداع ---------------- */}
        <Card>
          <CardHeader>
            <CardTitle className="text-green-700">إيداع رصيد</CardTitle>
          </CardHeader>
          <CardContent>
            <form onSubmit={handleDeposit} className="space-y-4">
              <div className="space-y-2">
                <Label htmlFor="deposit_amount">المبلغ (ر.س)</Label>
                <Input
                  id="deposit_amount"
                  type="number"
                  placeholder="أدخل المبلغ المراد إيداعه"
                  value={depositAmount}
                  onChange={(e) => setDepositAmount(e.target.value)}
                  min="1"
                  step="0.01"
                  required
                />
              </div>
              <Button type="submit" disabled={isDepositing} className="w-full bg-green-600 hover:bg-green-700">
                {isDepositing ? 'جاري المعالجة...' : 'تأكيد الإيداع'}
              </Button>
            </form>
          </CardContent>
        </Card>

        {/* ---------------- نموذج السحب ---------------- */}
        <Card>
          <CardHeader>
            <CardTitle className="text-red-700">سحب رصيد</CardTitle>
          </CardHeader>
          <CardContent>
            <form onSubmit={handleWithdraw} className="space-y-4">
              <div className="space-y-2">
                <Label htmlFor="withdraw_amount">المبلغ (ر.س)</Label>
                <Input
                  id="withdraw_amount"
                  type="number"
                  placeholder="أدخل المبلغ المراد سحبه"
                  value={withdrawAmount}
                  onChange={(e) => setWithdrawAmount(e.target.value)}
                  min="1"
                  max={wallet.balance} // منع طلب سحب أكبر من الرصيد من الواجهة
                  step="0.01"
                  required
                />
              </div>
              <Button type="submit" variant="destructive" disabled={isWithdrawing} className="w-full">
                {isWithdrawing ? 'جاري المعالجة...' : 'طلب سحب'}
              </Button>
            </form>
          </CardContent>
        </Card>
      </div>

      {/* ---------------- سجل العمليات ---------------- */}
      <Card>
        <CardHeader>
          <CardTitle>سجل العمليات (Transactions)</CardTitle>
        </CardHeader>
        <CardContent>
          {transactions.length === 0 ? (
            <p className="text-gray-500 text-center py-4">لا توجد حركات مالية مسجلة.</p>
          ) : (
            <div className="overflow-x-auto">
              <table className="w-full text-sm text-right">
                <thead>
                  <tr className="border-b bg-gray-50">
                    <th className="p-3">رقم العملية</th>
                    <th className="p-3">النوع</th>
                    <th className="p-3">المبلغ</th>
                    <th className="p-3">التاريخ</th>
                    <th className="p-3">الحالة</th>
                  </tr>
                </thead>
                <tbody>
                  {transactions.map((tx) => (
                    <tr key={tx.id} className="border-b hover:bg-gray-50">
                      <td className="p-3">#{tx.id}</td>
                      <td className="p-3">
                        {tx.type === 'deposit' ? 'إيداع' : tx.type === 'withdraw' ? 'سحب' : 'دفع طلب'}
                      </td>
                      <td className={`p-3 font-bold ${tx.type === 'deposit' ? 'text-green-600' : 'text-red-600'}`} dir="ltr">
                        {tx.type === 'deposit' ? '+' : '-'}{tx.amount}
                      </td>
                      <td className="p-3">
                        {new Date(tx.created_at).toLocaleDateString('ar-SA')}
                      </td>
                      <td className="p-3">
                        {/* تلوين الحالة بناءً على قيمتها المتوقعة */}
                        <span className={`px-2 py-1 rounded-full text-xs ${
                          tx.status === 'completed' ? 'bg-green-100 text-green-800' :
                          tx.status === 'pending' ? 'bg-yellow-100 text-yellow-800' :
                          'bg-gray-100 text-gray-800'
                        }`}>
                          {tx.status === 'completed' ? 'مكتملة' : tx.status === 'pending' ? 'قيد الانتظار' : tx.status}
                        </span>
                      </td>
                    </tr>
                  ))}
                </tbody>
              </table>
            </div>
          )}
        </CardContent>
      </Card>
    </div>
  );
}

