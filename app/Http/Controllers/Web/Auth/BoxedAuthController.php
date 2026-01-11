<?php

namespace App\Http\Controllers\Web\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\Web\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class BoxedAuthController extends Controller
{
    public function showSignInForm()
    {
        return view('admin.apps.auth.boxed.sign-in', [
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
            return redirect()->route("dashboard.analytics");
        }
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function showSignUpForm()
    {
        return view('admin.apps.auth.boxed.sign-up', [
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

    return redirect()->route('sign-in');
}

}
