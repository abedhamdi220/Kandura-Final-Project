import React, { useState, useEffect } from 'react';
import api from '../api';
import { useToast } from '../hooks/use-toast';
import { Card, CardHeader, CardTitle, CardContent } from '../components/ui/card';
import { Button } from '../components/ui/button';
import { Badge } from '../components/ui/badge';

export default function NotificationsView() {
  const { toast } = useToast();
  const [notifications, setNotifications] = useState([]);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    fetchNotifications();
  }, []);

  const fetchNotifications = async () => {
    setLoading(true);
    try {
      // يتوافق مع NotificationController@index
      const response = await api.get('/customer/notifications');
      // افتراض أن البيانات تأتي مرتبة من الأحدث للأقدم
      setNotifications(response.data.data || []);
    } catch (error) {
      console.error('فشل جلب الإشعارات', error);
      toast({
        variant: "destructive",
        title: "خطأ",
        description: "لم نتمكن من جلب الإشعارات الخاصة بك.",
      });
    } finally {
      setLoading(false);
    }
  };

  const markAsRead = async (id) => {
    try {
      // إصلاح خطأ النص الحرفي (String Literal Error) بإضافة الـ Backticks الصحيحة
      await api.patch(`/customer/notifications/${id}/read`);

      // تحديث الحالة محلياً لتجنب إعادة جلب كل البيانات
      setNotifications(notifications.map(notif =>
        notif.id === id ? { ...notif, is_read: true } : notif
      ));
    } catch (error) {
       console.error('فشل تحديد الإشعار كمقروء', error);
    }
  };

  if (loading) {
    return <div className="text-center p-8 text-gray-500">جاري تحميل الإشعارات...</div>;
  }

  return (
    <div className="space-y-6">
      <Card>
        <CardHeader className="flex flex-row items-center justify-between">
          <CardTitle>الإشعارات</CardTitle>
          <Button variant="outline" size="sm" onClick={fetchNotifications}>
            تحديث
          </Button>
        </CardHeader>
        <CardContent>
          {notifications.length === 0 ? (
            <div className="p-8 text-center text-gray-500 bg-gray-50 rounded-lg">
              لا توجد إشعارات حالياً.
            </div>
          ) : (
            <div className="space-y-4">
              {notifications.map((notification) => (
                <div
                  key={notification.id}
                  className={`p-4 border rounded-lg transition-colors flex justify-between items-start ${notification.is_read ? 'bg-white border-gray-200' : 'bg-blue-50 border-blue-200'}`}
                >
                  <div className="space-y-1">
                    <div className="flex items-center gap-2">
                      <h4 className="font-bold">{notification.title}</h4>
                      {!notification.is_read && <Badge variant="default" className="bg-blue-500 h-5 text-[10px]">جديد</Badge>}
                    </div>
                    <p className="text-sm text-gray-700">{notification.body}</p>
                    <span className="text-xs text-gray-400 block mt-2">
                      {new Date(notification.created_at).toLocaleString('ar-SA')}
                    </span>
                  </div>

                  {!notification.is_read && (
                    <Button
                      variant="ghost"
                      size="sm"
                      className="text-xs text-blue-600 hover:text-blue-800"
                      onClick={() => markAsRead(notification.id)}
                    >
                      تحديد كمقروء
                    </Button>
                  )}
                </div>
              ))}
            </div>
          )}
        </CardContent>
      </Card>
    </div>
  );
}

