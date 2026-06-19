import React, { useState, useEffect } from 'react';
import api from '../api';
import { useToast } from '../hooks/use-toast';
import { Card, CardHeader, CardTitle, CardContent } from '../components/ui/card';
import { Button } from '../components/ui/button';
import { Input } from '../components/ui/input';
import { Label } from '../components/ui/label';
import { Textarea } from '../components/ui/textarea';

export default function ReviewsView() {
  const { toast } = useToast();
  const [reviews, setReviews] = useState([]);
  const [loading, setLoading] = useState(true);

  // حالة الفورم لإضافة تقييم
  const [showForm, setShowForm] = useState(false);
  const [newReview, setNewReview] = useState({
    design_id: '',
    rating: 5,
    comment: ''
  });
  const [isSubmitting, setIsSubmitting] = useState(false);

  useEffect(() => {
    fetchReviews();
  }, []);

  const fetchReviews = async () => {
    setLoading(true);
    try {
      const response = await api.get('/customer/reviews');
      setReviews(response.data.data || []);
    } catch (error) {
      console.error('فشل جلب التقييمات', error);
      toast({ variant: "destructive", title: "خطأ", description: "لم نتمكن من جلب التقييمات الخاصة بك." });
    } finally {
      setLoading(false);
    }
  };

  const handleSubmitReview = async (e) => {
    e.preventDefault();
    setIsSubmitting(true);
    try {
      const payload = {
        design_id: parseInt(newReview.design_id),
        rating: parseInt(newReview.rating),
        comment: newReview.comment
      };

      await api.post('/customer/reviews', payload);

      toast({ title: "شكراً لك", description: "تم إرسال تقييمك بنجاح." });
      setNewReview({ design_id: '', rating: 5, comment: '' });
      setShowForm(false);
      fetchReviews();
    } catch (error) {
      toast({
        variant: "destructive",
        title: "فشل الإرسال",
        description: error.message || "يرجى التأكد من إدخال جميع البيانات (مثل رقم التصميم)."
      });
    } finally {
      setIsSubmitting(false);
    }
  };

  const renderStars = (rating) => {
    return (
      <div className="flex text-yellow-400">
        {[...Array(5)].map((_, i) => (
          <svg key={i} className={`w-4 h-4 ${i < rating ? 'fill-current' : 'text-gray-300 fill-current'}`} viewBox="0 0 20 20">
            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
          </svg>
        ))}
      </div>
    );
  };

  return (
    <div className="space-y-6">
      <Card>
        <CardHeader className="flex flex-row items-center justify-between">
          <CardTitle>تقييماتي</CardTitle>
          <Button variant={showForm ? "secondary" : "default"} size="sm" onClick={() => setShowForm(!showForm)}>
            {showForm ? 'إلغاء' : 'إضافة تقييم (تجربة)'}
          </Button>
        </CardHeader>
        <CardContent>

          {showForm && (
            <form onSubmit={handleSubmitReview} className="mb-6 p-4 bg-gray-50 border rounded-md space-y-4">
              <div className="grid grid-cols-2 gap-4">
                 <div className="space-y-2">
                    <Label htmlFor="design_id">رقم التصميم / المنتج</Label>
                    <Input
                      id="design_id"
                      type="number"
                      placeholder="مثال: 1"
                      value={newReview.design_id}
                      onChange={(e) => setNewReview({...newReview, design_id: e.target.value})}
                      required
                    />
                 </div>
                 <div className="space-y-2">
                    <Label htmlFor="rating">التقييم (من 1 إلى 5)</Label>
                    <Input
                      id="rating"
                      type="number"
                      min="1" max="5"
                      value={newReview.rating}
                      onChange={(e) => setNewReview({...newReview, rating: e.target.value})}
                      required
                    />
                 </div>
              </div>
              <div className="space-y-2">
                 <Label htmlFor="comment">التعليق</Label>
                 <Textarea
                   id="comment"
                   placeholder="شاركنا رأيك في المنتج..."
                   value={newReview.comment}
                   onChange={(e) => setNewReview({...newReview, comment: e.target.value})}
                   required
                 />
              </div>
              <Button type="submit" disabled={isSubmitting}>
                {isSubmitting ? 'جاري الإرسال...' : 'إرسال التقييم'}
              </Button>
            </form>
          )}

          {loading ? (
             <p className="text-gray-500 text-sm text-center py-4">جاري تحميل تقييماتك...</p>
          ) : reviews.length === 0 ? (
             <div className="p-8 text-center text-gray-500 bg-gray-50 rounded-lg">
                لم تقم بإضافة أي تقييمات بعد.
             </div>
          ) : (
            <div className="space-y-4">
              {reviews.map((review) => (
                <div key={review.id} className="p-4 border rounded-lg">
                  <div className="flex justify-between items-start mb-2">
                    <div>
                      <h4 className="font-bold text-sm">تصميم #{review.design_id}</h4>
                      {renderStars(review.rating)}
                    </div>
                    <span className="text-xs text-gray-500">{new Date(review.created_at).toLocaleDateString('ar-SA')}</span>
                  </div>
                  <p className="text-gray-700 mt-2 text-sm">{review.comment}</p>
                </div>
              ))}
            </div>
          )}
        </CardContent>
      </Card>
    </div>
  );
}

