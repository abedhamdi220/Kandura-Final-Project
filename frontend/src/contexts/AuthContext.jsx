import React, { createContext, useState, useEffect } from 'react';
import api from '../api';

export const AuthContext = createContext(null);

export const AuthProvider = ({ children }) => {
const [user, setUser] = useState(null);
const [isAuthenticated, setIsAuthenticated] = useState(false);
const [loading, setLoading] = useState(true);

// التحقق من حالة المستخدم عند تحميل التطبيق
useEffect(() => {
const initAuth = async () => {
const token = localStorage.getItem('token');
if (token) {
try {
// استخدام ProfileController لجلب بيانات المستخدم الحالي
const response = await api.get('/customer/profile');
// Laravel Resources عادة تغلف البيانات داخل 'data'
setUser(response.data.data);
setIsAuthenticated(true);
} catch (error) {
console.error('فشل التحقق من الجلسة:', error);
localStorage.removeItem('token');
setIsAuthenticated(false);
setUser(null);
}
}
setLoading(false);
};

initAuth();


}, []);

// دالة تسجيل الدخول (تتوافق مع LoginRequest)
const login = async (credentials) => {
try {
const response = await api.post('/auth/login', credentials);
const { token, user: userData } = response.data.data;

  localStorage.setItem('token', token);
  setUser(userData);
  setIsAuthenticated(true);
  return { success: true, data: userData };
} catch (error) {
  throw error; // سيتم التقاطه في الواجهة (عبر الـ Interceptor)
}


};

// دالة التسجيل (تتوافق مع RegisterRequest)
const register = async (userData) => {
try {
const response = await api.post('/auth/register', userData);
const { token, user: newUserData } = response.data.data;

  localStorage.setItem('token', token);
  setUser(newUserData);
  setIsAuthenticated(true);
  return { success: true, data: newUserData };
} catch (error) {
  throw error;
}


};

// دالة تسجيل الخروج
const logout = async () => {
try {
await api.post('/auth/logout');
} catch (error) {
console.error('حدث خطأ أثناء تسجيل الخروج من الخادم', error);
} finally {
localStorage.removeItem('token');
setUser(null);
setIsAuthenticated(false);
}
};

// دالة مساعدة لتحديث حالة المستخدم محلياً (ستستخدم في مرحلة الـ Profile)
const updateUserState = (updatedData) => {
setUser(updatedData);
};

return (
<AuthContext.Provider value={{
user,
isAuthenticated,
loading,
login,
register,
logout,
updateUserState
}}>
{!loading && children}
</AuthContext.Provider>
);
};
