<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SettingController extends Controller
{
    public function index()
    {
        $setting = Setting::first();

        if (!$setting) {
            $setting = Setting::create([
                'shop_name' => 'B-REST PROVISION CENTER',
                'theme' => 'green',
                'currency' => 'NGN',
                'receipt_size' => '80mm',
                'low_stock_threshold' => 5,
            ]);
        }

        return view('settings.index', compact('setting'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'shop_name' => 'required|string|max:255',
            'shop_address' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:30',
            'receipt_footer' => 'nullable|string|max:1000',
            'theme' => 'required|in:green,red,orange,dark',
            'currency' => 'required|in:NGN,USD,GBP,EUR',
            'receipt_size' => 'required|in:58mm,80mm,A4',
            'low_stock_threshold' => 'required|integer|min:1|max:1000',
        ]);

        $setting = Setting::first();

        if (!$setting) {
            $setting = new Setting();
        }

        $setting->fill($validated);
        $setting->save();

        return redirect()->route('settings.index')
            ->with('success', 'System settings updated successfully!');
    }

    public function saveResetPin(Request $request)
    {
        $validated = $request->validate([
            'reset_pin' => ['required', 'digits:4', 'confirmed'],
            'current_password' => ['required', 'string'],
        ]);

        $user = $request->user();

        if (!Hash::check($validated['current_password'], $user->password)) {
            return back()
                ->withErrors([
                    'current_password' => 'Your current password is incorrect.',
                ])
                ->withInput();
        }

        $setting = Setting::first();

        if (!$setting) {
            $setting = new Setting();
        }

        $setting->reset_pin_hash = Hash::make($validated['reset_pin']);
        $setting->save();

        return redirect()->route('settings.index')
            ->with('success', 'System reset PIN saved securely.');
    }
}