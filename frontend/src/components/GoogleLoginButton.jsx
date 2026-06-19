import React, { useState } from 'react';
import api from '../api';
import { GoogleOAuthProvider, GoogleLogin } from '@react-oauth/google';
import { toast } from 'sonner';
import { useAuth } from '../hooks/useAuth';

const GOOGLE_CLIENT_ID = process.env.REACT_APP_GOOGLE_CLIENT_ID;

export default function GoogleLoginButton({ text = "continue_with" }) {
  const [loading, setLoading] = useState(false);
  const { updateUserState } = useAuth();

  const handleGoogleSuccess = async (credentialResponse) => {
    setLoading(true);
    try {
      const googleToken = credentialResponse.credential;

      const response = await api.post('/auth/google', {
        credential: googleToken
      });

      const { token, user } = response.data.data || response.data;

      localStorage.setItem('token', token);

      toast.success('تم تسجيل الدخول بنجاح!');
      updateUserState(user);

      // التحديث الإجباري للتأكد من تفعيل التوجيه السليم من App.js وتحديث الـ Layout بالكامل
      window.location.reload();

    } catch (error) {
      console.error('Google login error:', error);
      const errorMsg = error?.message || 'حدث خطأ أثناء تسجيل الدخول بواسطة جوجل';
      toast.error(errorMsg);
    } finally {
      setLoading(false);
    }
  };

  const handleGoogleError = () => {
    toast.error('فشل الاتصال بخدمة جوجل، يرجى المحاولة مرة أخرى.');
  };

  return (
    <GoogleOAuthProvider clientId={GOOGLE_CLIENT_ID}>
      <div className={`w-full flex justify-center ${loading ? 'opacity-50 pointer-events-none' : ''}`}>
        <GoogleLogin
          onSuccess={handleGoogleSuccess}
          onError={handleGoogleError}
          useOneTap={false}
          theme="outline"
          text={text}
          shape="rectangular"
          width="100%"
          locale="ar"
        />
      </div>
    </GoogleOAuthProvider>
  );
}
