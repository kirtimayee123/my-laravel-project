<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class SettingController extends Controller
{
    public function index() {
        $settings = Setting::allKeyed();
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request) {
        $data = $request->except(['_token', '_method']);
        foreach ($data as $key => $value) {
            Setting::set($key, $value);
        }
        return back()->with('success', 'Settings updated successfully!');
    }

    public function changePassword(Request $request) {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:6|confirmed',
        ]);
        $admin = Admin::find(session('admin_id'));
        if (!Hash::check($request->current_password, $admin->password)) {
            return back()->with('error', 'Current password is incorrect.');
        }
        $admin->update(['password' => Hash::make($request->new_password)]);
        return back()->with('success', 'Password changed successfully!');
    }
}
