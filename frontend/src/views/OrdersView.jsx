import React, { useState, useEffect } from 'react';
import api from '../api';
import { useToast } from '../hooks/use-toast';
import { Card, CardHeader, CardTitle, CardContent } from '../components/ui/card';
import { Badge } from '../components/ui/badge';
import { Button } from '../components/ui/button';
import { Input } from '../components/ui/input';
import { Label } from '../components/ui/label';
import { Textarea } from '../components/ui/textarea';

export default function OrdersView() {
  const { toast } = useToast();
  const [orders, setOrders] = useState([]);
  const [loading, setLoading] = useState(true);
  const [selectedOrder, setSelectedOrder] = useState(null);

  // حالة التقييم
  const [reviewingItemId, setReviewingItemId] = useState(null); // id العنصر الذي يتم تقييمه
  const [reviewData, setReviewData] = useState({ rating: 5, comment: '' });
  const [isSubmittingReview, setIsSubmittingReview] = useState(false);

  useEffect(() => {
    fetchOrders();
  }, []);

  const fetchOrders = async () => {
    setLoading(true);
    try {
      const response = await api.get('/customer/orders');
      setOrders(response.data.data || []);
    } catch (error) {
      console.error('فشل جلب الطلبات', error);
      toast({
        variant: "destructive",
        title: 'خطأ',
        description: 'حدث خطأ أثناء جلب قائمة الطلبات.',
      });
    } finally {
      setLoading(false);
    }
  };

  const fetchOrderDetails = async (id) => {
    try {
      const response = await api.get(`/customer/orders/${id}`);
      setSelectedOrder(response.data.data);
      // إغلاق أي نموذج تقييم مفتوح عند عرض طلب جديد
      setReviewingItemId(null);
    } catch (error) {
       toast({
        variant: "destructive",
        title: 'خطأ',
        description: 'حدث خطأ أثناء جلب تفاصيل الطلب.',
      });
    }
  };

  // معالجة إرسال التقييم
  const handleSubmitReview = async (e, designId) => {
    e.preventDefault();
    setIsSubmittingReview(true);
    try {
      const payload = {
        design_id: parseInt(designId),
        rating: parseInt(reviewData.rating),
        comment: reviewData.comment
      };

      // يفترض أن ReviewController@store يتعامل مع هذا
      await api.post('/customer/reviews', payload);

      toast({ title: "شكراً لك", description: "تم إرسال تقييمك بنجاح." });

      // تفريغ الفورم وإغلاقه
      setReviewingItemId(null);
      setReviewData({ rating: 5, comment: '' });

    } catch (error) {
      toast({
        variant: "destructive",
        title: "فشل الإرسال",
        description: error.message || "حدث خطأ أثناء محاولة إرسال التقييم."
      });
    } finally {
      setIsSubmittingReview(false);
    }
  };

  const getStatusBadge = (status) => {
    switch(status) {
      case 'pending': return <Badge variant="secondary">قيد الانتظار</Badge>;
      case 'processing': return <Badge variant="default" className="bg-blue-500">جاري التجهيز</Badge>;
      case 'shipped': return <Badge variant="default" className="bg-purple-500">تم الشحن</Badge>;
      case 'delivered': return <Badge variant="default" className="bg-green-500">تم التوصيل</Badge>;
      case 'cancelled': return <Badge variant="destructive">ملغي</Badge>;
      default: return <Badge variant="outline">{status}</Badge>;
    }
  };

  if (loading) {
    return <div className="text-center p-8 text-gray-500">جاري تحميل الطلبات...</div>;
  }

  return (
    <div className="space-y-6">
      {/* ---------------- تفاصيل الطلب ---------------- */}
      {selectedOrder && (
        <Card className="mb-6 border-blue-200">
          <CardHeader className="bg-blue-50 flex flex-row justify-between items-center">
            <CardTitle>تفاصيل الطلب #{selectedOrder.id}</CardTitle>
            <Button variant="ghost" size="sm" onClick={() => setSelectedOrder(null)}>إغلاق</Button>
          </CardHeader>
          <CardContent className="pt-4 space-y-4">
            <div className="grid grid-cols-2 gap-4 text-sm mb-6 border-b pb-4">
               <div>
                 <span className="text-gray-500 block">تاريخ الطلب:</span>
                 <span className="font-bold">{new Date(selectedOrder.created_at).toLocaleDateString('ar-SA')}</span>
               </div>
               <div>
                 <span className="text-gray-500 block">الحالة:</span>
                 {getStatusBadge(selectedOrder.status)}
               </div>
               <div>
                 <span className="text-gray-500 block">الإجمالي:</span>
                 <span className="font-bold text-lg text-blue-700">{selectedOrder.total_amount} ر.س</span>
               </div>
               <div>
                 <span className="text-gray-500 block">طريقة الدفع:</span>
                 <span className="font-bold">{selectedOrder.payment_method || 'غير محدد'}</span>
               </div>
            </div>

            {/* عرض المنتجات داخل الطلب */}
            <div>
              <h4 className="font-bold mb-3 text-lg">المنتجات:</h4>
              <ul className="space-y-4">
                {selectedOrder.items && selectedOrder.items.map((item, index) => (
                   <li key={index} className="p-4 border rounded-md shadow-sm bg-white">
                      <div className="flex justify-between items-start">
                        <div>
                           <span className="font-bold block text-lg">{item.design?.name || `تصميم مخصص #${item.design_id}`}</span>
                           <span className="text-gray-500 text-sm">الكمية: {item.quantity}</span>
                        </div>
                        <span className="font-bold text-lg">{item.price} ر.س</span>
                      </div>

                      {/* إظهار زر التقييم فقط إذا كان الطلب 'delivered' */}
                      {selectedOrder.status === 'delivered' && item.design_id && (
                        <div className="mt-4 pt-4 border-t border-gray-100">
                          {reviewingItemId === item.id ? (
                            <form onSubmit={(e) => handleSubmitReview(e, item.design_id)} className="bg-gray-50 p-4 rounded-md space-y-3">
                               <h5 className="font-bold text-sm text-gray-700">تقييم هذا المنتج:</h5>
                               <div className="space-y-2">
                                  <Label>التقييم (1-5)</Label>
                                  <Input
                                    type="number" min="1" max="5" required
                                    value={reviewData.rating}
                                    onChange={(e) => setReviewData({...reviewData, rating: e.target.value})}
                                    className="max-w-[100px]"
                                  />
                               </div>
                               <div className="space-y-2">
                                  <Label>التعليق</Label>
                                  <Textarea
                                    placeholder="اكتب رأيك هنا..." required
                                    value={reviewData.comment}
                                    onChange={(e) => setReviewData({...reviewData, comment: e.target.value})}
                                  />
                               </div>
                               <div className="flex gap-2">
                                  <Button type="submit" disabled={isSubmittingReview} size="sm">
                                    {isSubmittingReview ? 'جاري الإرسال...' : 'إرسال التقييم'}
                                  </Button>
                                  <Button type="button" variant="outline" size="sm" onClick={() => setReviewingItemId(null)}>
                                    إلغاء
                                  </Button>
                               </div>
                            </form>
                          ) : (
                            <Button
                              variant="outline"
                              size="sm"
                              onClick={() => {
                                setReviewingItemId(item.id);
                                setReviewData({ rating: 5, comment: '' });
                              }}
                            >
                              + أضف تقييماً للمنتج
                            </Button>
                          )}
                        </div>
                      )}
                   </li>
                ))}
              </ul>
            </div>
          </CardContent>
        </Card>
      )}

      {/* ---------------- قائمة الطلبات ---------------- */}
      <Card>
        <CardHeader>
          <CardTitle>سجل الطلبات</CardTitle>
        </CardHeader>
        <CardContent>
          {orders.length === 0 ? (
            <p className="text-gray-500 text-center py-4">لم تقم بأي طلبات بعد.</p>
          ) : (
            <div className="overflow-x-auto">
              <table className="w-full text-sm text-right">
                <thead>
                  <tr className="border-b bg-gray-50">
                    <th className="p-3">رقم الطلب</th>
                    <th className="p-3">التاريخ</th>
                    <th className="p-3">الإجمالي</th>
                    <th className="p-3">الحالة</th>
                    <th className="p-3">إجراء</th>
                  </tr>
                </thead>
                <tbody>
                  {orders.map((order) => (
                    <tr key={order.id} className="border-b hover:bg-gray-50 transition-colors">
                      <td className="p-3 font-bold">#{order.id}</td>
                      <td className="p-3">{new Date(order.created_at).toLocaleDateString('ar-SA')}</td>
                      <td className="p-3 font-bold">{order.total_amount} ر.س</td>
                      <td className="p-3">{getStatusBadge(order.status)}</td>
                      <td className="p-3">
                        <Button
                          variant={selectedOrder?.id === order.id ? "default" : "outline"}
                          size="sm"
                          onClick={() => fetchOrderDetails(order.id)}
                        >
                          عرض التفاصيل
                        </Button>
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
