<?php

namespace App\Http\Controllers\Backend;

use Illuminate\Http\Request;
use App\Rules\ValidImageType;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use App\Trait\FileHandler;

class WebsiteSettingController extends Controller
{
    public $fileHandler;

    public function __construct(FileHandler $fileHandler)
    {
        $this->fileHandler = $fileHandler;
    }

    public function websiteGeneral(Request $request)
    {
        return view('backend.settings.website-settings.general');
    }

    public function websiteInfoUpdate(Request $request)
    {
        $request->validate([
            'site_name' => 'required',
            'site_url' => 'url',
            'site_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048'
        ]);

        if ($request->hasFile('site_logo') && !$this->saveBrandingImage($request->file('site_logo'), 'site_logo')) {
            return back()->with('error', 'The logo could not be saved. Please try again.');
        }

        foreach ($request->except('_token', 'site_logo') as $key => $value) {
            if (!empty($value)) {
                writeConfig($key, $value);
            }
        }

        return redirect()->route('backend.admin.settings.website.general', ['active-tab' => 'website-info'])
            ->with('success', 'Settings updated successfully!');
    }

    /**
     * Store a logo or icon on the uploads disk, which deployments do not reset, and use it from now on
     */
    private function saveBrandingImage($file, string $key): bool
    {
        $name = $key . '_' . uniqid() . '.' . strtolower($file->getClientOriginalExtension());
        $old = readConfig($key);

        try {
            $path = $this->fileHandler->fileUploadAndGetPath($file, '/public/media/branding', $name);
            if (!Storage::disk(uploadDisk())->exists($path)) {
                return false;
            }
        } catch (\Throwable $e) {
            \Log::error('Could not store ' . $key . ': ' . $e->getMessage());
            return false;
        }

        writeConfig($key, $path);

        // Only an earlier upload is deleted, never a picture that comes with the site
        if (str_starts_with((string) $old, 'media/branding/')) {
            $this->fileHandler->secureUnlink($old);
        }

        return true;
    }

    public function websiteContactsUpdate(Request $request)
    {
        foreach ($request->except('_token') as $key => $value) {
            writeConfig($key, $value);
        }
        Artisan::call('config:clear');
        return to_route('backend.admin.settings.website.general', ['active-tab' => 'contacts'])
            ->with('success', 'Updated successfully');
    }

    public function websiteSocialLinkUpdate(Request $request)
    {
        foreach ($request->except('_token') as $key => $value) {
            writeConfig($key, $value);
        }
        Artisan::call('config:clear');
        return to_route('backend.admin.settings.website.general', ['active-tab' => 'social-links'])
            ->with('success', 'Updated successfully');
    }

    public function websiteStyleSettingsUpdate(Request $request)
    {
        $request->validate([
            'site_logo' => ['file', 'max:2048', new ValidImageType],
            'favicon_icon' => ['file', 'max:2048', new ValidImageType],
            'favicon_icon_apple' => ['file', 'max:2048', new ValidImageType],
        ]);

        writeConfig('newsletter_subscribe', $request->newsletter_subscribe);

        foreach (['site_logo', 'favicon_icon', 'favicon_icon_apple'] as $key) {
            if ($request->hasFile($key) && !$this->saveBrandingImage($request->file($key), $key)) {
                return back()->with('error', 'The picture could not be saved. Please try again.');
            }
        }
        Artisan::call('config:clear');
        return to_route('backend.admin.settings.website.general', ['active-tab' => 'style-settings'])
            ->with('success', 'Updated successfully');
    }

    public function websiteCustomCssUpdate(Request $request)
    {
        writeConfig('custom_css', $request->custom_css);
        Artisan::call('config:clear');
        return to_route('backend.admin.settings.website.general', ['active-tab' => 'custom-css'])
            ->with('success', 'Updated successfully');
    }

    public function websiteNotificationSettingsUpdate(Request $request)
    {
        foreach ($request->except('_token') as $key => $value) {
            writeConfig($key, $value);
        }
        Artisan::call('config:clear');
        return to_route('backend.admin.settings.website.general', ['active-tab' => 'notification-settings'])
            ->with('success', 'Updated successfully');
    }
    

    public function websiteStatusUpdate(Request $request)
    {
        writeConfig('is_live', $request->is_live);
        Artisan::call('config:clear');
        return to_route('backend.admin.settings.website.general', ['active-tab' => 'website-status'])
            ->with('success', 'Updated successfully');
    }
    public function websiteInvoiceUpdate(Request $request)
    {
        foreach ($request->except('_token') as $key => $value) {
            writeConfig($key, $value);
        }
        Artisan::call('config:clear');
        return to_route('backend.admin.settings.website.general', ['active-tab' => 'invoice-settings'])
            ->with('success', 'Updated successfully');
    }
}
