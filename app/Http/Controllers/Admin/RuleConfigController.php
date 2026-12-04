<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RuleConfig;
use App\Services\RuleConfigService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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
        $validated = $request->validate([
            'brand_name' => ['required', 'string', 'max:100'],
            'brand_tagline' => ['required', 'string', 'max:160'],
            'company_root_code' => ['required', 'string', 'max:32'],
            'sponsor_bonus_amount' => ['required', 'integer', 'min:0'],
            'admin_fee_percent' => ['required', 'integer', 'min:0', 'max:50'],
            'level_bonus_depth' => ['required', 'integer', 'min:1', 'max:10'],
            'level_bonus_gen_1' => ['required', 'integer', 'min:0'],
            'level_bonus_gen_2' => ['required', 'integer', 'min:0'],
            'level_bonus_gen_3' => ['required', 'integer', 'min:0'],
            'level_bonus_gen_4' => ['required', 'integer', 'min:0'],
            'level_bonus_gen_5' => ['required', 'integer', 'min:0'],
            'max_daily_level_bonus' => ['required', 'integer', 'min:0'],
            'max_daily_level_omzet' => ['required', 'integer', 'min:0'],
            'wa_gateway_provider' => ['required', 'in:log,fonnte,starsender,wablas'],
            'wa_api_token' => ['nullable', 'string', 'max:255'],
            'wa_sender_number' => ['nullable', 'string', 'max:32'],
            'wa_activation_template' => ['required', 'string'],
            'label_member' => ['required', 'string', 'max:60'],
            'label_sponsor' => ['required', 'string', 'max:60'],
            'label_sponsor_bonus' => ['required', 'string', 'max:80'],
            'label_level_bonus' => ['required', 'string', 'max:80'],
            'label_network' => ['required', 'string', 'max:80'],
        ]);

        $validated['company_root_code'] = strtoupper(trim($validated['company_root_code']));
        $validated['feature_level_bonus_enabled'] = $request->boolean('feature_level_bonus_enabled') ? '1' : '0';
        $validated['feature_visual_tree_enabled'] = $request->boolean('feature_visual_tree_enabled') ? '1' : '0';

        $this->rules->setMany($validated);

        return back()->with('success', 'Pengaturan sistem (Rules Config) berhasil disimpan.');
    }
}
