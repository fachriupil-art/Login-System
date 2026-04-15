<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        // Ambil semua data ID dan Value
        $settings = Setting::pluck('value', 'key');
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->except('_token');

        if (isset($data['shop_wa_code']) && isset($data['shop_wa_number'])) {
            $data['shop_wa'] = $data['shop_wa_code'] . ltrim($data['shop_wa_number'], '0');
        }

        foreach ($data as $id_panggil => $isi_baru) {
            Setting::updateOrCreate(
                ['key' => $id_panggil], 
                ['value' => $isi_baru]
            );
        }
        return back()->with('success', 'Semua pengaturan berhasil diperbarui!');
    }
}