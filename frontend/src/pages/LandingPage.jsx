import React, { useState } from "react";
import { Sparkles, Wand2, Heart, TrendingUp, ArrowRight, Star } from "lucide-react";
import { Button } from "../components/ui/button";
import { Input } from "../components/ui/input";
import { Dialog, DialogContent, DialogHeader, DialogTitle } from "../components/ui/dialog";
import { Tabs, TabsContent, TabsList, TabsTrigger } from "../components/ui/tabs";
import WhatsAppButton from "../components/WhatsAppButton";
import GoogleLoginButton from "../components/GoogleLoginButton";
import { GoogleOAuthProvider } from '@react-oauth/google';
import { useAuth } from "../hooks/useAuth";
import { toast } from "sonner";

const GOOGLE_CLIENT_ID = process.env.REACT_APP_GOOGLE_CLIENT_ID || "YOUR_GOOGLE_CLIENT_ID";

function LandingPageContent() {
  const { login, register } = useAuth();

  // إدارة حالة الصفحة محلياً
  const [showAuth, setShowAuth] = useState(false);
  const [authMode, setAuthMode] = useState("login");
  const [loading, setLoading] = useState(false);
  const [formData, setFormData] = useState({ username: "", email: "", password: "" });

  const handleInputChange = (e) => {
    setFormData({ ...formData, [e.target.name]: e.target.value });
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    setLoading(true);
    try {
      if (authMode === "login") {
        await login({ username: formData.username, password: formData.password });
        toast.success("تم تسجيل الدخول بنجاح");
      } else {
        await register(formData);
        toast.success("تم إنشاء الحساب بنجاح");
      }
    } catch (error) {
      toast.error(error?.message || "حدث خطأ أثناء المصادقة");
    } finally {
      setLoading(false);
    }
  };

  return (
    <div className="min-h-screen bg-gradient-to-br from-[#F5F0E8] via-[#E8DCC8] to-[#F5F0E8] font-sans" dir="rtl">
      {/* Navigation */}
      <nav className="fixed w-full bg-white/80 backdrop-blur-md border-b border-[#3E2723]/10 z-50">
        <div className="container mx-auto px-6 py-4 flex justify-between items-center">
          <div className="flex items-center gap-2">
            <div className="p-2 bg-gradient-to-br from-[#D4AF37] to-[#B8941F] rounded-xl">
              <Sparkles className="w-6 h-6 text-white" />
            </div>
            <span className="text-2xl font-black text-[#3E2723]">استوديو التصميم</span>
          </div>
          <div className="flex gap-4">
            <Button variant="ghost" onClick={() => { setAuthMode("login"); setShowAuth(true); }} className="text-[#5D4037] font-bold">تسجيل الدخول</Button>
            <Button onClick={() => { setAuthMode("register"); setShowAuth(true); }} className="bg-[#D4AF37] hover:bg-[#B8941F] text-black font-bold shadow-lg">ابدأ مجاناً</Button>
          </div>
        </div>
      </nav>

      {/* Hero Section */}
      <section className="pt-32 pb-20 px-6">
        <div className="container mx-auto max-w-6xl text-center">
          <div className="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/60 border border-[#D4AF37]/30 text-[#D4AF37] mb-8 font-bold text-sm shadow-sm">
            <Star className="w-4 h-4 fill-current" /> أحدث ثورة في عالم الأزياء بالذكاء الاصطناعي
          </div>
          <h1 className="text-5xl md:text-7xl font-black text-[#3E2723] mb-6 leading-tight">
            صمم ملابسك <span className="text-transparent bg-clip-text bg-gradient-to-l from-[#D4AF37] to-[#B8941F]">بخيالك</span>
          </h1>
          <p className="text-xl text-[#5D4037] mb-12 max-w-2xl mx-auto leading-relaxed">
            استخدم قوة الذكاء الاصطناعي لتحويل أفكارك إلى تصاميم أزياء حقيقية، نطبعها لك بأعلى جودة ونوصلها لباب بيتك.
          </p>
          <div className="flex flex-col sm:flex-row justify-center gap-4">
            <Button onClick={() => { setAuthMode("register"); setShowAuth(true); }} className="bg-[#D4AF37] hover:bg-[#B8941F] text-black font-black text-lg h-14 px-8 rounded-2xl shadow-xl shadow-[#D4AF37]/20 transition-all hover:-translate-y-1">
              ابتكر تصميمك الأول <Wand2 className="w-5 h-5 mr-2" />
            </Button>
            <Button variant="outline" className="h-14 px-8 rounded-2xl font-bold text-[#3E2723] border-[#3E2723]/20 hover:bg-white/50">
              تصفح المعرض <ArrowRight className="w-5 h-5 mr-2" />
            </Button>
          </div>
        </div>
      </section>

      {/* Stats Section */}
      <section className="py-12 bg-white/40 border-y border-[#3E2723]/5">
        <div className="container mx-auto px-6 max-w-5xl">
          <div className="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
            <div><div className="text-4xl font-black text-[#D4AF37] mb-2">+10K</div><div className="text-sm font-bold text-[#5D4037]">تصميم مبتكر</div></div>
            <div><div className="text-4xl font-black text-[#D4AF37] mb-2">%99</div><div className="text-sm font-bold text-[#5D4037]">دقة الطباعة</div></div>
            <div><div className="text-4xl font-black text-[#D4AF37] mb-2">24h</div><div className="text-sm font-bold text-[#5D4037]">سرعة التنفيذ</div></div>
            <div><div className="text-4xl font-black text-[#D4AF37] mb-2">+5K</div><div className="text-sm font-bold text-[#5D4037]">عميل سعيد</div></div>
          </div>
        </div>
      </section>

      {/* Steps Section */}
      <section className="py-24 px-6">
        <div className="container mx-auto max-w-6xl">
          <h2 className="text-3xl md:text-5xl font-black text-center text-[#3E2723] mb-16">كيف يعمل استوديو الذكاء الاصطناعي؟</h2>
          <div className="grid md:grid-cols-3 gap-12">
            {[
              { icon: Wand2, title: "1. صِف فكرتك", desc: "اكتب ما تتخيله، وسيقوم الذكاء الاصطناعي بتحويل كلماتك إلى تصميم بصري مذهل." },
              { icon: Heart, title: "2. اختر القطعة", desc: "اختر نوع الملابس (تيشيرت، هودي، إلخ) والمقاس المناسب لك ولونك المفضل." },
              { icon: TrendingUp, title: "3. استلم طلبك", desc: "سنقوم بطباعة التصميم بأحدث التقنيات وشحنه إليك أينما كنت." }
            ].map((step, idx) => (
              <div key={idx} className="relative bg-white/60 backdrop-blur-sm p-8 rounded-3xl border border-[#3E2723]/10 hover:shadow-xl transition-all">
                <div className="absolute -top-6 -right-6 w-12 h-12 bg-[#D4AF37] rounded-full flex items-center justify-center text-white font-black text-xl shadow-lg">{idx + 1}</div>
                <step.icon className="w-12 h-12 text-[#D4AF37] mb-6" />
                <h3 className="text-2xl font-bold text-[#3E2723] mb-4">{step.title}</h3>
                <p className="text-[#5D4037] leading-relaxed">{step.desc}</p>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* Footer */}
      <footer className="bg-[#3E2723] text-white py-12 px-6">
        <div className="container mx-auto max-w-6xl text-center">
          <div className="flex items-center justify-center gap-2 mb-6"><Sparkles className="w-6 h-6 text-[#D4AF37]" /><span className="text-2xl font-black">استوديو التصميم</span></div>
          <p className="text-white/60 mb-8">منصة الابتكار الأولى في الشرق الأوسط لتصميم وطباعة الأزياء بالذكاء الاصطناعي.</p>
          <div className="text-white/40 text-sm">© {new Date().getFullYear()} جميع الحقوق محفوظة.</div>
        </div>
      </footer>

      <WhatsAppButton />

      {/* Auth Modal */}
      <Dialog open={showAuth} onOpenChange={setShowAuth}>
        <DialogContent className="sm:max-w-md bg-white border-none shadow-2xl rounded-3xl p-0 overflow-hidden" dir="rtl">
          <div className="bg-gradient-to-l from-[#D4AF37] to-[#B8941F] p-6 text-white text-center relative overflow-hidden">
            <div className="absolute -right-10 -top-10 opacity-20"><Sparkles className="w-32 h-32" /></div>
            <DialogHeader><DialogTitle className="text-3xl font-black text-white relative z-10">مرحباً بك في المستقبل</DialogTitle></DialogHeader>
            <p className="text-white/90 mt-2 relative z-10">سجل الآن وابدأ في تحويل خيالك إلى واقع</p>
          </div>

          <div className="p-6">
            <Tabs value={authMode} onValueChange={setAuthMode} className="w-full">
              <TabsList className="grid w-full grid-cols-2 mb-6 bg-zinc-100 p-1 rounded-xl">
                <TabsTrigger value="login" className="rounded-lg font-bold">دخول</TabsTrigger>
                <TabsTrigger value="register" className="rounded-lg font-bold">حساب جديد</TabsTrigger>
              </TabsList>

              <TabsContent value="login">
                <form onSubmit={handleSubmit} className="space-y-4">
                  <div className="space-y-2">
                    <label className="text-sm font-bold text-[#5D4037]">اسم المستخدم / الإيميل</label>
                    <Input name="username" value={formData.username} onChange={handleInputChange} className="h-12 bg-zinc-50" required />
                  </div>
                  <div className="space-y-2">
                    <label className="text-sm font-bold text-[#5D4037]">كلمة المرور</label>
                    <Input name="password" type="password" value={formData.password} onChange={handleInputChange} className="h-12 bg-zinc-50" required />
                  </div>
                  <Button type="submit" disabled={loading} className="w-full h-12 bg-[#D4AF37] hover:bg-[#B8941F] text-black font-black text-lg mt-2">
                    {loading ? "جاري التحقق..." : "تسجيل الدخول"}
                  </Button>
                </form>
              </TabsContent>

              <TabsContent value="register">
                <form onSubmit={handleSubmit} className="space-y-4">
                  <div className="space-y-2">
                    <label className="text-sm font-bold text-[#5D4037]">اسم المستخدم</label>
                    <Input name="username" value={formData.username} onChange={handleInputChange} className="h-12 bg-zinc-50" required />
                  </div>
                  <div className="space-y-2">
                    <label className="text-sm font-bold text-[#5D4037]">البريد الإلكتروني (Gmail فقط)</label>
                    <Input name="email" type="email" value={formData.email} onChange={handleInputChange} placeholder="example@gmail.com" className="h-12 bg-zinc-50" dir="ltr" required />
                  </div>
                  <div className="space-y-2">
                    <label className="text-sm font-bold text-[#5D4037]">كلمة المرور</label>
                    <Input name="password" type="password" value={formData.password} onChange={handleInputChange} className="h-12 bg-zinc-50" placeholder="6 أحرف على الأقل (حروف وأرقام)" required />
                  </div>
                  <Button type="submit" disabled={loading} className="w-full h-12 bg-[#D4AF37] hover:bg-[#B8941F] text-black font-black text-lg mt-2">
                    {loading ? "جاري الإنشاء..." : "إنشاء حساب جديد"}
                  </Button>
                </form>
              </TabsContent>
            </Tabs>

            <div className="relative my-8">
              <div className="absolute inset-0 flex items-center"><span className="w-full border-t border-zinc-200" /></div>
              <div className="relative flex justify-center text-xs uppercase"><span className="bg-white px-2 text-zinc-500 font-bold">أو باستخدام</span></div>
            </div>

            <GoogleLoginButton text={authMode === "login" ? "تسجيل الدخول باستخدام جوجل" : "إنشاء حساب باستخدام جوجل"} />
          </div>
        </DialogContent>
      </Dialog>
    </div>
  );
}

export default function LandingPage() {
  return (
    <GoogleOAuthProvider clientId={GOOGLE_CLIENT_ID}>
      <LandingPageContent />
    </GoogleOAuthProvider>
  );
}
