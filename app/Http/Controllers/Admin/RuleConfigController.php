<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RuleConfig;
use App\Services\RuleConfigService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RuleConfigController extends Controller
{
    public function __construct(private readonly RuleConfigService $rules) {}

    public function edit(): View
    {
        $configs = RuleConfig::query()->orderBy('id')->get()->groupBy('group');

        return view('admin.rules', [
            'labels' => $this->rules->labels(),
            'levelEnabled' => $this->rules->isLevelBonusEnabled(),
            'configs' => $configs,
            'values' => $this->rules->all(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $provider = $request->input('wa_gateway_provider');

        $validated = $request->validate([
            'brand_name' => ['required', 'string', 'max:100'],
            'brand_tagline' => ['required', 'string', 'max:160'],
            'company_root_code' => ['required', 'string', 'max:32'],
            'sponsor_bonus_amount' => ['required', 'integer', 'min:0'],
            'admin_fee_percent' => ['required', 'integer', 'min:0', 'max:50'],
            'level_bonus_depth' => ['sometimes', 'nullable', 'integer', 'min:1', 'max:10'],
            'level_bonus_gen_1' => ['required', 'integer', 'min:0'],
            'level_bonus_gen_2' => ['sometimes', 'nullable', 'integer', 'min:0'],
            'level_bonus_gen_3' => ['sometimes', 'nullable', 'integer', 'min:0'],
            'level_bonus_gen_4' => ['sometimes', 'nullable', 'integer', 'min:0'],
            'level_bonus_gen_5' => ['sometimes', 'nullable', 'integer', 'min:0'],
            'max_daily_level_bonus' => ['sometimes', 'nullable', 'integer', 'min:0'],
            'max_daily_level_omzet' => ['sometimes', 'nullable', 'integer', 'min:0'],
            'wa_gateway_provider' => ['required', 'in:log,fonnte,starsender,wablas,meta_cloud_api'],
            'wa_fonnte_api_token' => [Rule::requiredIf($provider === 'fonnte'), 'nullable', 'string', 'max:255'],
            'wa_starsender_api_token' => [Rule::requiredIf($provider === 'starsender'), 'nullable', 'string', 'max:255'],
            'wa_wablas_api_token' => [Rule::requiredIf($provider === 'wablas'), 'nullable', 'string', 'max:255'],
            'wa_meta_access_token' => [Rule::requiredIf($provider === 'meta_cloud_api'), 'nullable', 'string', 'max:1024'],
            'wa_meta_phone_number_id' => [Rule::requiredIf($provider === 'meta_cloud_api'), 'nullable', 'string', 'max:64'],
            'wa_meta_template_name' => [Rule::requiredIf($provider === 'meta_cloud_api'), 'nullable', 'string', 'max:512', 'regex:/^[a-z0-9_]+$/'],
            'wa_meta_template_language' => [Rule::requiredIf($provider === 'meta_cloud_api'), 'nullable', 'string', 'max:16', 'regex:/^[a-z]{2}(_[A-Z]{2})?$/'],
            'wa_activation_template' => ['required', 'string'],
            'label_member' => ['required', 'string', 'max:60'],
            'label_sponsor' => ['required', 'string', 'max:60'],
            'label_sponsor_bonus' => ['required', 'string', 'max:80'],
            'label_level_bonus' => ['required', 'string', 'max:80'],
            'label_network' => ['required', 'string', 'max:80'],
        ]);

        foreach ([
            'level_bonus_depth',
            'max_daily_level_bonus',
            'max_daily_level_omzet',
            'level_bonus_gen_2',
            'level_bonus_gen_3',
            'level_bonus_gen_4',
            'level_bonus_gen_5',
        ] as $hiddenLevelKey) {
            if (! array_key_exists($hiddenLevelKey, $validated) || $validated[$hiddenLevelKey] === null) {
                unset($validated[$hiddenLevelKey]);
            }
        }

        $validated['company_root_code'] = strtoupper(trim($validated['company_root_code']));
        $validated['feature_level_bonus_enabled'] = $request->boolean('feature_level_bonus_enabled') ? '1' : '0';
        $validated['feature_visual_tree_enabled'] = $request->boolean('feature_visual_tree_enabled') ? '1' : '0';

        $this->rules->setMany($validated);

        return back()->with('success', 'Pengaturan sistem (Rules Config) berhasil disimpan.');
    }
}
