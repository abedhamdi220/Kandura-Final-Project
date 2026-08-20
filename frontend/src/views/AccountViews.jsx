import React, { useState, useEffect } from 'react';
import api from '../api';
import { useAuth } from '../hooks/useAuth';
import { useToast } from '../hooks/use-toast';
import { Card, CardHeader, CardTitle, CardContent } from '../components/ui/card';
import { Input } from '../components/ui/input';
import { Button } from '../components/ui/button';
import { Label } from '../components/ui/label';

export default function AccountViews() {
  const { user, updateUserState } = useAuth();
  const { toast } = useToast();

  // ================= STATE: PROFILE =================
  const [profileData, setProfileData] = useState({
    first_name: '',
    last_name: '',
    phone: '',
    email: '',
  });
  const [loadingProfile, setLoadingProfile] = useState(false);

  // ================= STATE: ADDRESSES =================
  const [addresses, setAddresses] = useState([]);
  const [loadingAddresses, setLoadingAddresses] = useState(false);
  const [showAddressForm, setShowAddressForm] = useState(false);
  const [newAddress, setNewAddress] = useState({
    city: '',
    street: '',
    details: '',
  });
  const [submittingAddress, setSubmittingAddress] = useState(false);

  // ================= EFFECTS =================
  useEffect(() => {
    if (user) {
      setProfileData({
        first_name: user.first_name || '',
        last_name: user.last_name || '',
        phone: user.phone || '',
        email: user.email || '',
      });
    }
  }, [user]);

  useEffect(() => {
    fetchAddresses();
  }, []);

  // ================= HANDLERS: PROFILE =================
  const handleProfileUpdate = async (e) => {
    e.preventDefault();
    setLoadingProfile(true);
    try {
      const payload = {
        first_name: profileData.first_name,
        last_name: profileData.last_name,
        phone: profileData.phone,
      };

      const response = await api.put('/customer/profile', payload);
      updateUserState(response.data.data);

      toast({
        title: 'تم التحديث بنجاح',
        description: 'تم حفظ بيانات الملف الشخصي.',
      });
    } catch (error) {
      toast({
        variant: "destructive",
        title: 'فشل في التحديث',
        description: error.message || 'يرجى مراجعة البيانات المدخلة.',
      });
    } finally {
      setLoadingProfile(false);
    }
  };

  const handleProfileChange = (e) => {
    setProfileData({ ...profileData, [e.target.name]: e.target.value });
  };

  // ================= HANDLERS: ADDRESSES =================
  const fetchAddresses = async () => {
    setLoadingAddresses(true);
    try {
      const response = await api.get('/customer/addresses');
      setAddresses(response.data.data || []);
    } catch (error) {
      console.error('فشل جلب العناوين', error);
    } finally {
      setLoadingAddresses(false);
    }
  };

  const handleAddressChange = (e) => {
    setNewAddress({ ...newAddress, [e.target.name]: e.target.value });
  };

  const submitNewAddress = async (e) => {
    e.preventDefault();
    setSubmittingAddress(true);
    try {
      // تتوافق مع StoreAddressRequest
      await api.post('/customer/addresses', newAddress);

      toast({
        title: 'تمت الإضافة',
        description: 'تمت إضافة العنوان الجديد بنجاح.',
      });

      // تفريغ الفورم بعد الإضافة بنجاح
      setNewAddress({ city: '', street: '', details: '' });
      setShowAddressForm(false);

      // تحديث قائمة العناوين
      fetchAddresses();
    } catch (error) {
      toast({
        variant: "destructive",
        title: 'خطأ في الإضافة',
        description: error.message || 'تأكد من إدخال جميع البيانات المطلوبة.',
      });
    } finally {
      setSubmittingAddress(false);
    }
  };

  const deleteAddress = async (id) => {
    if (!window.confirm('هل أنت متأكد من حذف هذا العنوان؟')) return;

    try {
      await api.delete(`/customer/addresses/${id}`);
      toast({
        title: 'تم الحذف',
        description: 'تم حذف العنوان بنجاح.',
      });
      fetchAddresses(); // تحديث القائمة
    } catch (error) {
      toast({
        variant: "destructive",
        title: 'خطأ في الحذف',
        description: error.message || 'حدث خطأ أثناء محاولة حذف العنوان.',
      });
    }
  };

  return (
    <div className="space-y-6">
      {/* ----------------- قسم الملف الشخصي ----------------- */}
      <Card>
        <CardHeader>
          <CardTitle>الملف الشخصي</CardTitle>
        </CardHeader>
        <CardContent>
          <form onSubmit={handleProfileUpdate} className="space-y-4">
            <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div className="space-y-2">
                <Label htmlFor="first_name">الاسم الأول</Label>
                <Input
                  id="first_name"
                  name="first_name"
                  value={profileData.first_name}
                  onChange={handleProfileChange}
                  required
                />
              </div>
              <div className="space-y-2">
                <Label htmlFor="last_name">الاسم الأخير</Label>
                <Input
                  id="last_name"
                  name="last_name"
                  value={profileData.last_name}
                  onChange={handleProfileChange}
                  required
                />
              </div>
            </div>

            <div className="space-y-2">
              <Label htmlFor="phone">رقم الهاتف</Label>
              <Input
                id="phone"
                name="phone"
                value={profileData.phone}
                onChange={handleProfileChange}
                required
                dir="ltr"
                className="text-right"
              />
            </div>

            <div className="space-y-2">
              <Label htmlFor="email">البريد الإلكتروني</Label>
              <Input
                id="email"
                name="email"
                type="email"
                value={profileData.email}
                disabled
                className="bg-gray-100 cursor-not-allowed opacity-70"
              />
            </div>

            <Button type="submit" disabled={loadingProfile} className="w-full md:w-auto">
              {loadingProfile ? 'جاري الحفظ...' : 'حفظ التغييرات'}
            </Button>
          </form>
        </CardContent>
      </Card>

      {/* ----------------- قسم العناوين ----------------- */}
      <Card>
        <CardHeader className="flex flex-row items-center justify-between">
          <CardTitle>دفتر العناوين</CardTitle>
          <Button
            variant={showAddressForm ? "secondary" : "default"}
            onClick={() => setShowAddressForm(!showAddressForm)}
          >
            {showAddressForm ? 'إلغاء' : '+ إضافة عنوان'}
          </Button>
        </CardHeader>
        <CardContent>

          {/* نموذج إضافة عنوان جديد */}
          {showAddressForm && (
            <form onSubmit={submitNewAddress} className="mb-6 p-4 bg-gray-50 border rounded-md space-y-4">
              <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div className="space-y-2">
                  <Label htmlFor="city">المدينة</Label>
                  <Input
                    id="city"
                    name="city"
                    placeholder="مثال: الرياض"
                    value={newAddress.city}
                    onChange={handleAddressChange}
                    required
                  />
                </div>
                <div className="space-y-2">
                  <Label htmlFor="street">الشارع / الحي</Label>
                  <Input
                    id="street"
                    name="street"
                    placeholder="مثال: حي الملقا، شارع الأمير محمد"
                    value={newAddress.street}
                    onChange={handleAddressChange}
                    required
                  />
                </div>
              </div>
              <div className="space-y-2">
                <Label htmlFor="details">تفاصيل إضافية (اختياري)</Label>
                <Input
                  id="details"
                  name="details"
                  placeholder="رقم المبنى، الدور، الشقة..."
                  value={newAddress.details}
                  onChange={handleAddressChange}
                />
              </div>
              <Button type="submit" disabled={submittingAddress} className="w-full md:w-auto">
                {submittingAddress ? 'جاري الإضافة...' : 'حفظ العنوان'}
              </Button>
            </form>
          )}

          {/* قائمة العناوين */}
          {loadingAddresses ? (
            <p className="text-gray-500 text-sm">جاري تحميل العناوين...</p>
          ) : addresses.length === 0 ? (
            <div className="p-4 bg-gray-50 border border-dashed rounded-md text-center text-gray-500 text-sm">
              لا توجد عناوين محفوظة حالياً.
            </div>
          ) : (
            <div className="grid gap-4 md:grid-cols-2">
              {addresses.map((address) => (
                <div key={address.id} className="p-4 border rounded-md flex flex-col justify-between hover:border-gray-400 transition-colors">
                  <div>
                    <h4 className="font-bold text-lg mb-1">{address.city}</h4>
                    <p className="text-gray-700 text-sm">{address.street}</p>
                    {address.details && <p className="text-gray-500 text-sm mt-1">{address.details}</p>}
                  </div>
                  <div className="mt-4 flex gap-2">
                    <Button
                      variant="destructive"
                      size="sm"
                      onClick={() => deleteAddress(address.id)}
                    >
                      حذف
                    </Button>
                  </div>
                </div>
              ))}
            </div>
          )}

        </CardContent>
      </Card>
    </div>
  );
}

