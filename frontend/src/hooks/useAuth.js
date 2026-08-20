import { useContext } from 'react';
import { AuthContext } from '../contexts/AuthContext';

// Hook بسيط ونظيف للوصول إلى Context المصادقة في أي مكان بالتطبيق
export const useAuth = () => {
  const context = useContext(AuthContext);
  if (!context) {
    throw new Error('useAuth must be used within an AuthProvider');
  }
  return context;
};

export default useAuth;
