import React, { useState, useEffect } from 'react';
import api from '../api';
import { useToast } from '../hooks/use-toast';
import { Card, CardHeader, CardTitle, CardContent } from '../components/ui/card';
import { Button } from '../components/ui/button';
import { RadioGroup, RadioGroupItem } from '../components/ui/radio-group';
import { Label } from '../components/ui/label';
import { Input } from '../components/ui/input';

export default function CheckoutView({ cartItems = [], initialTotalAmount = 0, onCheckoutSuccess }) {
  const { toast } = useToast();

  const [addresses, setAddresses] = useState([]);
  const [selectedAddressId, setSelectedAddressId] = useState('');
  const [paymentMethod, setPaymentMethod] = useState('wallet');
  const [isProcessing, setIsProcessing] = useState(false);

  // حالة الكوبون
  const [couponCode, setCouponCode] = useState('');
  const [appliedCoupon, setAppliedCoupon] = useState(null);
  const [isApplyingCoupon, setIsApplyingCoupon] = useState(false);
  const [discountAmount, setDiscountAmount] = useState(0);

  // حساب الإجمالي النهائي بعد الخصم
  const finalTotalAmount = Math.max(0, initialTotalAmount - discountAmount);

  useEffect(() => {
    const fetchAddresses = async () => {
      try {
        const response = await api.get('/customer/addresses');
        const userAddresses = response.data.data || [];
        setAddresses(userAddresses);
        if (userAddresses.length > 0) {
          setSelectedAddressId(userAddresses[0].id.toString());
        }
      } catch (error) {
        console.error('فشل جلب العناوين', error);
      }
    };
    fetchAddresses();
  }, []);

  const handleApplyCoupon = async (e) => {
    e.preventDefault();
    if (!couponCode) return;

    setIsApplyingCoupon(true);
    try {
      // إرسال طلب للتحقق من الكوبون
      const response = await api.post('/customer/coupons/check', { code: couponCode, total_amount: initialTotalAmount });

      const couponData = response.data.data;
      setAppliedCoupon(couponData);

      // حساب الخصم محلياً للواجهة البصرية
      let calculatedDiscount = 0;
      if (couponData.type === 'percentage') {
         calculatedDiscount = (initialTotalAmount * couponData.value) / 100;
      } else if (couponData.type === 'fixed') {
         calculatedDiscount = couponData.value;
      }

      setDiscountAmount(calculatedDiscount);

      toast({ title: "تم تطبيق الكوبون", description: `لقد حصلت على خصم بقيمة ${calculatedDiscount} ر.س!` });
    } catch (error) {
      setAppliedCoupon(null);
      setDiscountAmount(0);
      toast({
        variant: "destructive",
        title: "كوبون غير صالح",
        description: error.message || "تأكد من صحة الكود وأنه لم تنتهِ صلاحيته.",
      });
    } finally {
      setIsApplyingCoupon(false);
    }
  };

  const handleRemoveCoupon = () => {
    setAppliedCoupon(null);
    setCouponCode('');
    setDiscountAmount(0);
  };

  const handleCheckout = async (e) => {
    e.preventDefault();
    if (!selectedAddressId) {
      toast({ variant: "destructive", title: "تنبيه", description: "الرجاء اختيار عنوان التوصيل." });
      return;
    }

    setIsProcessing(true);
    try {
      const payload = {
        address_id: parseInt(selectedAddressId),
        payment_method: paymentMethod,
        coupon_code: appliedCoupon ? appliedCoupon.code : null, // تمرير الكود إذا تم تطبيقه
        items: cartItems.map(item => ({
            design_id: item.designId,
            quantity: item.quantity,
            options: item.options
        }))
      };

      const response = await api.post('/customer/checkout', payload);

      toast({
        title: "تم استلام طلبك",
        description: `رقم الطلب الخاص بك هو #${response.data.data.order_id}`,
      });

      if (onCheckoutSuccess) onCheckoutSuccess(response.data.data);

    } catch (error) {
      toast({
        variant: "destructive",
        title: "فشل إتمام الطلب",
        description: error.message || "حدث خطأ أثناء محاولة تنفيذ الطلب.",
      });
    } finally {
      setIsProcessing(false);
    }
  };

  if (cartItems.length === 0) {
     return <div className="p-8 text-center">السلة فارغة.</div>;
  }

  return (
    <div className="max-w-2xl mx-auto space-y-6">
      <Card>
        <CardHeader>
          <CardTitle>إتمام الطلب (Checkout)</CardTitle>
        </CardHeader>
        <CardContent>
          <form onSubmit={handleCheckout} className="space-y-6">

            {/* --- اختيار العنوان --- */}
            <div className="space-y-4">
              <h3 className="font-bold text-lg border-b pb-2">1. عنوان التوصيل</h3>
              {addresses.length === 0 ? (
                <p className="text-red-500 text-sm">لا تملك أي عناوين محفوظة. يرجى إضافة عنوان من ملفك الشخصي أولاً.</p>
              ) : (
                <RadioGroup value={selectedAddressId} onValueChange={setSelectedAddressId} className="space-y-2">
                  {addresses.map((addr) => (
                    <div key={addr.id} className="flex items-center space-x-2 rtl:space-x-reverse border p-3 rounded-md">
                      <RadioGroupItem value={addr.id.toString()} id={`addr-${addr.id}`} />
                      <Label htmlFor={`addr-${addr.id}`} className="cursor-pointer flex-1">
                        {addr.city} - {addr.street} {addr.details && `(${addr.details})`}
                      </Label>
                    </div>
                  ))}
                </RadioGroup>
              )}
            </div>

            {/* --- نظام الكوبونات --- */}
            <div className="space-y-4">
              <h3 className="font-bold text-lg border-b pb-2">2. قسيمة الخصم (اختياري)</h3>
              {!appliedCoupon ? (
                <div className="flex gap-2">
                  <Input
                    placeholder="أدخل كود الخصم"
                    value={couponCode}
                    onChange={(e) => setCouponCode(e.target.value)}
                    className="flex-1"
                  />
                  <Button type="button" variant="secondary" onClick={handleApplyCoupon} disabled={!couponCode || isApplyingCoupon}>
                    {isApplyingCoupon ? 'جاري التحقق...' : 'تطبيق'}
                  </Button>
                </div>
              ) : (
                <div className="flex justify-between items-center bg-green-50 text-green-800 p-3 rounded-md border border-green-200">
                  <span>تم تطبيق كود الخصم: <strong>{appliedCoupon.code}</strong></span>
                  <Button type="button" variant="ghost" size="sm" onClick={handleRemoveCoupon} className="text-red-600 hover:text-red-800">
                    إزالة
                  </Button>
                </div>
              )}
            </div>

            {/* --- اختيار طريقة الدفع --- */}
            <div className="space-y-4">
              <h3 className="font-bold text-lg border-b pb-2">3. طريقة الدفع</h3>
              <RadioGroup value={paymentMethod} onValueChange={setPaymentMethod} className="space-y-2">
                <div className="flex items-center space-x-2 rtl:space-x-reverse border p-3 rounded-md">
                  <RadioGroupItem value="wallet" id="pay-wallet" />
                  <Label htmlFor="pay-wallet" className="cursor-pointer font-bold text-blue-700 w-full">الدفع عبر المحفظة</Label>
                </div>
                <div className="flex items-center space-x-2 rtl:space-x-reverse border p-3 rounded-md">
                  <RadioGroupItem value="cash" id="pay-cash" />
                  <Label htmlFor="pay-cash" className="cursor-pointer w-full">الدفع عند الاستلام (كاش)</Label>
                </div>
                <div className="flex items-center space-x-2 rtl:space-x-reverse border p-3 rounded-md">
                  <RadioGroupItem value="stripe" id="pay-stripe" />
                  <Label htmlFor="pay-stripe" className="cursor-pointer w-full">البطاقة الائتمانية (Stripe)</Label>
                </div>
              </RadioGroup>
            </div>

            {/* --- ملخص سريع وزر التأكيد --- */}
            <div className="bg-gray-50 p-4 rounded-md space-y-2 border">
               <div className="flex justify-between text-sm text-gray-500">
                  <span>المجموع الفرعي:</span>
                  <span>{initialTotalAmount} ر.س</span>
               </div>
               {discountAmount > 0 && (
                 <div className="flex justify-between text-sm text-green-600">
                    <span>الخصم:</span>
                    <span>- {discountAmount} ر.س</span>
                 </div>
               )}
               <div className="flex justify-between items-center border-t pt-2 mt-2">
                 <span className="font-bold">الإجمالي النهائي:</span>
                 <span className="text-2xl font-bold">{finalTotalAmount} ر.س</span>
               </div>

               <div className="pt-4">
                 <Button type="submit" size="lg" className="w-full" disabled={isProcessing || addresses.length === 0}>
                    {isProcessing ? 'جاري المعالجة...' : 'تأكيد الطلب الآن'}
                 </Button>
               </div>
            </div>
          </form>
        </CardContent>
      </Card>
    </div>
  );
}

