<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EcomPixel;
use App\Models\GeneralSetting;
use App\Models\GoogleTagManager;
use Illuminate\Http\Request;
use Brian2694\Toastr\Facades\Toastr;

class SocialEventController extends Controller
{
    public function index()
    {
        $settings = GeneralSetting::first();
        $pixels = EcomPixel::orderBy('id', 'desc')->get();
        $gtms = GoogleTagManager::orderBy('id', 'desc')->get();

        return view('backEnd.social-events.index', compact('settings', 'pixels', 'gtms'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'facebook_pixel_id' => 'nullable|string|max:255',
            'facebook_conversion_api_token' => 'nullable|string',
            'facebook_conversion_api_version' => 'nullable|in:v17.0,v16.0,v15.0',
            'facebook_custom_events' => 'nullable|string',

            'whatsapp_number' => 'nullable|string|max:255',
            'messenger_link' => 'nullable|string|max:255',
            'support_phone' => 'nullable|string|max:255',

            'gtm_browser_code' => 'nullable|string',
            'gtm_server_container_id' => 'nullable|string|max:255',
            'gtm_server_url' => 'nullable|string|max:255',

            'tiktok_pixel_id' => 'nullable|string|max:255',
            'tiktok_access_token' => 'nullable|string',
        ]);

        $settings = GeneralSetting::first();
        if (!$settings) {
            Toastr::error('Error', 'Settings not found');
            return redirect()->back();
        }

        $settings->update([
            'facebook_pixel_id' => $request->facebook_pixel_id,
            'facebook_conversion_api_token' => $request->facebook_conversion_api_token,
            'facebook_conversion_api_version' => $request->facebook_conversion_api_version ?? ($settings->facebook_conversion_api_version ?? 'v17.0'),
            'facebook_custom_events' => $request->facebook_custom_events,
            'facebook_server_side_tracking' => $request->has('facebook_server_side_tracking') ? 1 : 0,
            'facebook_enhanced_ecommerce' => $request->has('facebook_enhanced_ecommerce') ? 1 : 0,

            'whatsapp_number' => $request->whatsapp_number,
            'messenger_link' => $request->messenger_link,
            'support_phone' => $request->support_phone,

            'gtm_server_container_id' => $request->gtm_server_container_id,
            'gtm_server_url' => $request->gtm_server_url,
            'gtm_server_side_tracking' => $request->has('gtm_server_side_tracking') ? 1 : 0,

            'tiktok_pixel_id' => $request->tiktok_pixel_id,
            'tiktok_access_token' => $request->tiktok_access_token,
            'tiktok_server_side_tracking' => $request->has('tiktok_server_side_tracking') ? 1 : 0,
            'tiktok_browser_tracking' => $request->has('tiktok_browser_tracking') ? 1 : 0,
        ]);

        if ($request->filled('gtm_browser_code')) {
            GoogleTagManager::create([
                'code' => $request->gtm_browser_code,
                'status' => $request->has('gtm_browser_status') ? 1 : 0,
            ]);
        }

        if ($request->filled('pixel_code')) {
            EcomPixel::create([
                'code' => $request->pixel_code,
                'status' => $request->has('pixel_status') ? 1 : 0,
            ]);
        }

        Toastr::success('Success', 'Social event settings updated');
        return redirect()->back();
    }
}
