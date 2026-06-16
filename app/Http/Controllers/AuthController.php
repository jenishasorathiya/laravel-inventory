<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Str;
use App\Models\PasswordReset;

class AuthController extends Controller
{
    public function loginForm(){
        return view('auth.login');
    }

    public function registerForm(){
        return view('auth.register');
    }

    public function login(Request $request){
        $credentials= $request->validate([
            'email'=>'required|email',
            'password'=>'required'
        ]);

        if(Auth::attempt($credentials))
        {
            if(!Auth::user()->is_active){
                Auth::logout();
                return back()->withErrors(['email' => 'Account is deactivated. Contact admin.']);
            }

            $request->session()->regenerate();
            // Update last login time
            User::where('id', Auth::id())->update(['last_login_at'=> now()]);

            return redirect(Auth::User()->role->slug==='admin' ? '/admin/dashboard' : '/staff/dashboard');
        }

        return back()->withErrors(['error' => 'Invalid credentials']);
    } 

    public function register(Request $request){
        $request->validate([
            'name'=>'required',
            'email'=>'required|email|unique:users',
            'password'=>'required|confirmed|min:6',
        ]);

        User::create([
            'name'=> $request->name,
            'email'=> $request->email,
            'password'=> Hash::make($request->password),
            'role_id'=>3,
            'is_active'=>true
        ]);

        return redirect('/login')->with('success','Account Created');
    }

    public function changePasswordForm(){
        return view('auth.change-password');
    }

    public function changePassword(Request $request){
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:6|confirmed'
        ]);

        $user = auth()->user();

        if(!Hash::check($request->current_password , $user->password)){
            return back()->withErrors(['current_password' => 'Current password is incorrect']);
        }

        $user->update(['password' => Hash::make($request->password)]);

        return back()->with('success','Password Updated Successfully');
    }

    public function forgotPasswordForm(){
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request){
        $request->validate(['email' => 'required|email']);

        $user = User::where('email' , $request->email)->first();

        if(!$user){
            return back()->withErrors(['email' => 'Email not found']);
        }

        $token = Str::random(60);

        PasswordReset::create([
            'user_id' => $user->id,
            'token' => $token,
            'expires_at' => now()->addMinutes(30)
        ]);

        // Send email here (later step)
        // reset link: /reset-password/{token}
        return redirect('/reset-password/' . $token)->with('success','Password reset link sent');

        // return back()->with('success','Password reset link sent');
    }

    public function resetPasswordForm($token){
        return view('auth.reset-password', compact('token'));
    }

    public function resetPassword(Request $request){
        $request->validate([
            'token' => 'required',
            'password' => 'required|confirmed|min:6'
        ]);

        $reset = PasswordReset::where('token',$request->token)->where('expires_at','>',now())->first();

        if(!$reset){
            return back()->withErrors(['token' => 'Token is invalid or expired']);
        }

        User::where('id',$reset->user_id)->update(['password'=> Hash::make($request->password)]);

        $reset->delete();

        return redirect('/login')->with('success','Password reset successfully');
    }

    public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
