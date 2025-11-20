<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\Web\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class BoxedAuthController extends Controller
{
    public function showSignInForm()
    {
        return view('admin.auth.boxed.sign-in', [
            'catName'    => 'auth',
            'title'      => 'Sign In Boxed',
            'breadcrumbs' => ['Authentication', 'Sign In'],
            'scrollspy'  => 0,
            'simplePage' => 1,
        ]);
    }
    public function signIn(LoginRequest $request)
    {
        $credentials = $request->validated();
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->route('analytics');
        }
        return back()->withErrors([
            'email' => 'بيانات الاعتماد غير صحيحة.',
        ])->onlyInput('email');
    }

    public function showSignUpForm()
    {
        return view('admin.auth.boxed.sign-up', [
            'catName'    => 'auth',
            'title'      => 'Sign Up Boxed',
            'breadcrumbs' => ['Authentication', 'Sign Up'],
            'scrollspy'  => 0,
            'simplePage' => 1,
        ]);
    }
    public function logout(Request $request)
{
    Auth::guard('admin')->logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('boxedSignIn');
}

    // معالجة بيانات إنشاء حساب جديد
    // public function signUp(Request $request)
    // {
    //     // التحقق من صحة البيانات: الاسم والبريد وكلمة المرور وبعض القواعد
    //     $validated = $request->validate([
    //         'name'     => ['required', 'string', 'max:255'],
    //         'email'    => ['required', 'email', 'max:255', 'unique:users'], // البريد غير مكرر
    //         'password' => ['required', 'string', 'min:8'],
    //         // إذا كان لديك اختيار للموافقة على الشروط في الواجهة:
    //         'terms'    => ['accepted'],
    //     ]);

    //     // إنشاء المستخدم وتشفير كلمة المرور
    //     $admin = Admin::create([
    //         'name'     => $validated['name'],
    //         'email'    => $validated['email'],
    //         'password' => Hash::make($validated['password']),
    //     ]);

    //     // تسجيل المستخدم مباشرة بعد التسجيل
    //     Auth::login($admin);

    //     return redirect()->intended('dashboard');
    // }
}
