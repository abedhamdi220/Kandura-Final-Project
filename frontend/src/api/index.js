import axios from 'axios';

// إعداد الرابط الأساسي ليتجه إلى مسار الـ API فقط (api.php)
const api = axios.create({
  baseURL: process.env.REACT_APP_API_URL || 'http://localhost:8000/api',
  headers: {
    'Content-Type': 'application/json',
    'Accept': 'application/json',
  },
});

// Interceptor لإرفاق التوكن مع كل طلب مرسل
api.interceptors.request.use(
  (config) => {
    const token = localStorage.getItem('token');
    if (token) {
      config.headers.Authorization = `Bearer ${token}`;
    }
    return config;
  },
  (error) => Promise.reject(error)
);

// Interceptor لمعالجة استجابات الخادم والأخطاء بشكل موحد
api.interceptors.response.use(
  (response) => response,
  (error) => {
    if (error.response) {
      const { status, data } = error.response;

      // 1. معالجة أخطاء Laravel FormRequests (422 Unprocessable Entity)
      if (status === 422) {
        const validationErrors = data.errors;
        let errorMessage = data.message || 'يوجد خطأ في البيانات المدخلة';

        // استخراج أول رسالة خطأ لعرضها للمستخدم فوراً
        if (validationErrors) {
           const firstErrorKey = Object.keys(validationErrors)[0];
           errorMessage = validationErrors[firstErrorKey][0];
        }

        // إرجاع كائن خطأ مهيأ للواجهات
        return Promise.reject({ status, message: errorMessage, errors: validationErrors });
      }

      // 2. معالجة انتهاء الجلسة أو عدم الصلاحية (401 Unauthorized)
      if (status === 401) {
        localStorage.removeItem('token');
        // تفريغ التوكن وتوجيه المستخدم لتسجيل الدخول (يمكن تعديل المسار حسب الراوتر لديك)
        if (window.location.pathname !== '/login' && window.location.pathname !== '/') {
            window.location.href = '/';
        }
      }

      return Promise.reject({ status, message: data.message || 'حدث خطأ في الخادم' });
    }

    // أخطاء الشبكة (الخادم لا يستجيب)
    return Promise.reject({ message: 'تعذر الاتصال بالخادم، يرجى التحقق من اتصالك بالإنترنت.' });
  }
);

export default api;
