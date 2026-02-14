<?php

use App\Models\Brand;
use App\Models\BusinessSetting;


if (!function_exists('checkSetupGuideCacheKey')) {
    function checkSetupGuideCacheKey($key = '')
    {
        $checkSetupGuideCacheKeys = getWebConfig(name: 'setup_guide_requirements_for_admin') ?? [
            'general_setup' => 0,
            'shipping_method' => 0,
            'language_setup' => 0,
            'currency_setup' => 0,
            'customer_login' => 0,
            'google_map_apis' => 0,
            'notification_configuration' => 0,
            'digital_payment_setup' => 0,
            'offline_payment_setup' => 0,
            'inhouse_shop_setup' => 0,
        ];

        return $checkSetupGuideCacheKeys[$key] ?? false;
    }
}

if (!function_exists('updateSetupGuideCacheKey')) {
    function updateSetupGuideCacheKey($key = ''): void
    {
        $checkSetupGuideCacheKeys = getWebConfig(name: 'setup_guide_requirements_for_admin') ?? [];
        $checkSetupGuideCacheKeys = empty($checkSetupGuideCacheKeys) ? [] : $checkSetupGuideCacheKeys;

        if (!isset($checkSetupGuideCacheKeys[$key]) || $checkSetupGuideCacheKeys[$key] !== true) {
            $newCacheKeys = [];
            $newCacheKeys[$key] = true;
            $checkSetupGuideCacheKeys = array_merge($checkSetupGuideCacheKeys, $newCacheKeys);
            if (BusinessSetting::where(['type' => 'setup_guide_requirements_for_admin'])->first()) {
                BusinessSetting::where(['type' => 'setup_guide_requirements_for_admin'])->update([
                    'value' => json_encode($checkSetupGuideCacheKeys),
                ]);
            } else {
                BusinessSetting::create([
                    'type' => 'setup_guide_requirements_for_admin',
                    'value' => json_encode($checkSetupGuideCacheKeys),
                    'updated_at' => now()
                ]);
            }
            cacheRemoveByType(type: 'business_settings');
        }
    }
}

