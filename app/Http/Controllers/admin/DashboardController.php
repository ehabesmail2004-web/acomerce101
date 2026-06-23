<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.index');
    }

    public function settings()
{
    return view('admin.settings');
}
    public function updateCredentials(Request $request)
    {
        $request->validate([
            'email'            => 'required|email|unique:users,email,' . Auth::id(),
            'current_password' => 'required',
            'new_password'     => 'nullable|min:8|confirmed',
        ], [
            'email.required'            => 'البريد مطلوب',
            'email.email'               => 'صيغة البريد غير صحيحة',
            'email.unique'              => 'البريد مستخدم مسبقاً',
            'current_password.required' => 'كلمة المرور الحالية مطلوبة',
            'new_password.min'          => 'كلمة المرور الجديدة 8 أحرف على الأقل',
            'new_password.confirmed'    => 'كلمة المرور الجديدة غير متطابقة',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'كلمة المرور الحالية غير صحيحة']);
        }

        $user->email = $request->email;

        if ($request->filled('new_password')) {
            $user->password = Hash::make($request->new_password);
        }

        $user->save();

return back()->with('success', 'تم تحديث البيانات بنجاح');    }
}