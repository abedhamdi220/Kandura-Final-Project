import React, { useState, useEffect } from 'react';
import api from '../api';
import { useToast } from '../hooks/use-toast';
import { Card, CardContent } from '../components/ui/card';
import { Input } from '../components/ui/input';
import { Button } from '../components/ui/button';

export default function GalleryView() {
  const { toast } = useToast();
  const [designs, setDesigns] = useState([]);
  const [loading, setLoading] = useState(true);
  const [searchTerm, setSearchTerm] = useState('');

  useEffect(() => {
    fetchDesigns();
  }, []);

  const fetchDesigns = async (searchQuery = '') => {
    setLoading(true);
    try {
      const response = await api.get('/customer/designs', {
        params: {
          search: searchQuery
        }
      });
      setDesigns(response.data.data || []);
    } catch (error) {
      console.error('فشل جلب التصاميم', error);
      toast({
        variant: "destructive",
        title: "خطأ",
        description: "تعذر جلب قائمة التصاميم من الخادم.",
      });
    } finally {
      setLoading(false);
    }
  };

  const handleSearch = (e) => {
    e.preventDefault();
    fetchDesigns(searchTerm);
  };

  return (
    <div className="space-y-6">
      {/* ---------------- شريط البحث ---------------- */}
      <Card>
        <CardContent className="pt-6">
          <form onSubmit={handleSearch} className="flex gap-2">
            <Input
              type="text"
              placeholder="ابحث عن تصميم..."
              value={searchTerm}
              onChange={(e) => setSearchTerm(e.target.value)}
              className="flex-1"
            />
            <Button type="submit" disabled={loading}>
              {loading ? 'جاري البحث...' : 'بحث'}
            </Button>
            {searchTerm && (
              <Button
                type="button"
                variant="outline"
                onClick={() => {
                  setSearchTerm('');
                  fetchDesigns('');
                }}
              >
                مسح
              </Button>
            )}
          </form>
        </CardContent>
      </Card>

      {/* ---------------- شبكة التصاميم ---------------- */}
      {loading ? (
        <div className="text-center p-12 text-gray-500">جاري تحميل التصاميم...</div>
      ) : designs.length === 0 ? (
        <div className="text-center p-12 bg-gray-50 rounded-lg text-gray-500 border border-dashed">
          لا توجد تصاميم مطابقة لبحثك.
        </div>
      ) : (
        <div className="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
          {designs.map((design) => (
            <Card key={design.id} className="overflow-hidden hover:shadow-lg transition-shadow">
              <div className="aspect-square bg-gray-100 relative">
                {design.image_url ? (
                   <img src={design.image_url} alt={design.name} className="w-full h-full object-cover" />
                ) : (
                   <div className="flex items-center justify-center w-full h-full text-gray-400 text-sm">لا توجد صورة</div>
                )}
              </div>
              <CardContent className="p-4 space-y-2">
                <h3 className="font-bold text-lg truncate" title={design.name}>{design.name}</h3>
                <p className="text-sm text-gray-600 line-clamp-2">{design.description}</p>
                <div className="flex justify-between items-center pt-2">
                  <span className="font-bold text-blue-700">{design.price} ر.س</span>
                  <Button size="sm">التفاصيل</Button>
                </div>
              </CardContent>
            </Card>
          ))}
        </div>
      )}
    </div>
  );
}
