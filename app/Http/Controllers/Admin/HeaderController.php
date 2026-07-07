<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class HeaderController extends Controller
{
    public function edit()
    {
        $settings = Setting::whereIn('key', [
            'logo', 'brand_name', 'brand_tagline', 'contact_no', 'whatsapp','brand_name_prefix','developer_needs'
        ])->get()->pluck('value', 'key')->toArray();


     

        return view('admin.header.edit', compact('settings'));
    }

    public function update(Request $request)
    {
        try{
            $request->validate([
                'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
                'brand_name' => 'nullable|string|max:255',
                'brand_name_prefix' => 'nullable|string|max:255',
                'brand_tagline' => 'nullable|string|max:255',
                'contact_no' => 'nullable|string|max:255',
                'whatsapp' => 'nullable|string|max:255',
            ]);
    
            if ($request->hasFile('logo')) {
                $logoPath = $request->file('logo')->store('logos', 'public');
                Setting::updateOrCreate(['key' => 'logo'], ['value' => $logoPath]);
            }
    
            Setting::updateOrCreate(['key' => 'brand_name'], ['value' => $request->brand_name]);
            Setting::updateOrCreate(['key' => 'brand_tagline'], ['value' => $request->brand_tagline]);
            Setting::updateOrCreate(['key' => 'contact_no'], ['value' => $request->contact_no]);
            Setting::updateOrCreate(['key' => 'whatsapp'], ['value' => $request->whatsapp]);
            Setting::updateOrCreate(['key' => 'brand_name_prefix'], ['value' => $request->brand_name_prefix]);

            Setting::updateOrCreate(['key' => 'developer_need'], ['value' => json_encode($request->developer_needs)]);
    
            return redirect()->route('header.edit')->with('success', 'Header settings updated successfully.');
        }catch(\Exception $e){
            return back()->with('error', $e->getMessage());
        }
        
    }
}