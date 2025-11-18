<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;

use App\Http\Service\Global\AuthUserService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BoxedAuthController extends Controller
{


    public function __construct(protected AuthUserService $service)
    {
        $this->service = $service;
    }

    // عرض صفحة تسجيل الدخول (GET)
    public function signIn(Request $request)
    {
        return view('admin.auth.boxed.sign-in', [
            'catName'    => 'auth',
            'title'      => 'Sign In Boxed',
            'breadcrumbs' => ['Authentication', 'Sign In'],
            'scrollspy'  => 0,
            'simplePage' => 1,
            'device_name' => $request->header('User-Agent') ?? 'web',
        ]);
    }

    // معالجة POST تسجيل الدخول (يتصل بـ AuthUserService الذي يستخدم Passport)
    public function authenticate(LoginRequest $request)
    {
        $data = $request->validated();

        try {
            // ملاحظة: AuthUserService::login مُحدَّث ل Passport ويأخذ (email, password)
            $result = $this->service->login($data['email'], $data['password']);

            $user = $result['user'] ?? null;
            $token = $result['token'] ?? null;

            if (! $user) {
                return back()->withErrors(['email' => 'فشل تسجيل الدخول'])->withInput();
            }

            // سجل جلسة الويب
            $remember = $request->boolean('remember', false);
            Auth::login($user, $remember);

            // خزّن التوكن الصادر من Passport في الجلسة (اختياري — مفيد للـ API calls من الويب)
            if ($token) {
                session(['passport_token' => $token]);
            }

            // Redirect to intended (غيرّه حسب مشروعك)
            return redirect()->intended(route('analytics'))->with('success', 'تم تسجيل الدخول بنجاح');
        } catch (\Exception $e) {
            return back()
                ->withErrors(['email' => $e->getMessage()])
                ->withInput();
        }
    }

    // تسجيل خروج: نسحب التوكن من الجلسة وننهي الجلسة
    public function logout(Request $request)
    {
        $user = $request->user();
        // إن أردت إبطال توكن Passport محدد: استعمل AuthUserService->logout($user)
        if ($user) {
            // احذف token المخزن في الجلسة إن وُجد
            $token = session('passport_token');
            if ($token) {
                // يمكنك تنفيذ منطق إبطال التوكن إذا أردت (مثلاً بالبحث عن token string وحذفه)
                session()->forget('passport_token');
            }
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        return redirect()->route('boxedSignIn')->with('success', 'تم تسجيل الخروج');
    }
}
