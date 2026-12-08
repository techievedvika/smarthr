<?php

namespace App\Http\Controllers\Modules;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use DateTimeZone;

class CompanySettingController extends Controller
{
    private function companyId(): int
    {
        $admin = session('admin');
        $companyId = (int) ($admin->company_id ?? 0);

        abort_unless($companyId > 0 && empty($admin->is_platform), 403, 'Company access is required.');

        return $companyId;
    }
 
    public function company_settings()
    {
        $companyId = $this->companyId();
        $company = DB::table('companies')->where('id', $companyId)->first();

        abort_unless($company, 404, 'Company not found.');

        $savedSettings = DB::table('company_settings')->where('company_id', $companyId)->first();

        $settings = (object) array_merge([
            'logo_path' => null,
            'industry' => null,
            'registration_number' => null,
            'tax_number' => null,
            'contact_email' => null,
            'contact_phone' => null,
            'website' => null,
            'address' => null,
            'city' => null,
            'state' => null,
            'country' => null,
            'postal_code' => null
        ], config('company_settings.defaults', []), (array) $savedSettings);

        $timezones = DateTimeZone::listIdentifiers();
        $currencies = config('company_settings.currencies');
        $dateFormats = config('company_settings.date_formats');
        $logoUrl = $settings->logo_path ? asset($settings->logo_path) : null;

        return view('modules.settings.company_settings', compact('company', 'settings', 'timezones', 'currencies', 'dateFormats', 'logoUrl'));
    }

    public function update_company_settings(Request $request)
    {
        $companyId = $this->companyId();

        $data = $request->validate([
            'company_name' => 'required|string|max:150',
            'industry' => 'nullable|string|max:150',
            'registration_number' => 'nullable|string|max:100',
            'tax_number' => 'nullable|string|max:100',
            'contact_email' => 'nullable|email|max:255',
            'contact_phone' => 'nullable|string|max:30',
            'website' => 'nullable|url:http,https|max:255',
            'address' => 'nullable|string|max:1000',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'timezone' => 'required|timezone|max:100',
            'currency' => ['required', Rule::in(array_keys(config('company_settings.currencies')))],
            'date_format' => ['required', Rule::in(array_keys(config('company_settings.date_formats')))],
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048|prohibited_if:remove_logo,1',
            'remove_logo' => 'nullable|boolean'
        ]);

        $directory = 'backend_assets/document/company/' . $companyId;
        $newLogo = null;

        try {
            if ($request->hasFile('logo')) {
                $image = $request->file('logo');
                $imageName = Str::uuid() . '.' . $image->extension();

                File::ensureDirectoryExists(public_path($directory));

                $image->move(public_path($directory), $imageName);
                $newLogo = $directory . '/' . $imageName;
            }

            $result = DB::transaction(function () use ($companyId, $data, $newLogo, $request) {
                $company = DB::table('companies')->where('id', $companyId)->lockForUpdate()->first();

                abort_unless($company, 404, 'Company not found.');

                $existing = DB::table('company_settings')->where('company_id', $companyId)->first();
                $oldLogo = $existing->logo_path ?? null;
                $logoPath = $request->boolean('remove_logo') ? null : ($newLogo ?: $oldLogo);

                DB::table('companies')->where('id', $companyId)->update([
                    'company_name' => $data['company_name'],
                    'updated_at' => now()
                ]);

                $settingsData = array_merge(Arr::except($data, ['company_name', 'logo', 'remove_logo']), [
                    'logo_path' => $logoPath,
                    'updated_at' => now()
                ]);

                if ($existing) {
                    DB::table('company_settings')->where('company_id', $companyId)->update($settingsData);
                } else {
                    DB::table('company_settings')->insert(array_merge($settingsData, [
                        'company_id' => $companyId,
                        'created_at' => now()
                    ]));
                }

                return ['old_logo' => $oldLogo, 'logo_path' => $logoPath];
            });
        } catch (\Throwable $e) {
            if ($newLogo) {
                File::delete(public_path($newLogo));
            }

            throw $e;
        }

        if (!empty($result['old_logo']) && $result['old_logo'] !== $result['logo_path'] &&
            str_starts_with($result['old_logo'], $directory . '/')) {
            try {
                File::delete(public_path($result['old_logo']));
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return response()->json([
            'status' => true,
            'message' => 'Company settings updated successfully.',
            'logo_url' => $result['logo_path'] ? asset($result['logo_path']) : null
        ]);
    }
}