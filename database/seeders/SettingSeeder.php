<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            [
                'key'   => 'about_en',
                'value' => 'Welcome to our fashion store — your destination for modern, high-quality clothing and accessories. We curate the best styles for men and women, blending comfort with contemporary design. From casual everyday wear to statement pieces, our collections are crafted with care and delivered with passion. Shop with confidence and express your unique style.',
            ],
            [
                'key'   => 'about_ar',
                'value' => 'مرحباً بكم في متجر الأزياء لدينا — وجهتكم للملابس والإكسسوارات العصرية عالية الجودة. نختار لكم أفضل الأساليب للرجال والنساء، مع الجمع بين الراحة والتصميم المعاصر. من الملابس اليومية العادية إلى القطع المميزة، تُصنع مجموعاتنا بعناية وتُقدَّم بشغف. تسوق بثقة وعبّر عن أسلوبك الفريد.',
            ],
            [
                'key'   => 'phone',
                'value' => '+966 50 000 0000',
            ],
            [
                'key'   => 'email',
                'value' => 'support@fashionstore.com',
            ],
            [
                'key'   => 'address',
                'value' => 'Riyadh, Saudi Arabia',
            ],
            [
                'key'   => 'address_ar',
                'value' => 'الرياض، المملكة العربية السعودية',
            ],
            [
                'key'   => 'facebook',
                'value' => 'https://facebook.com',
            ],
            [
                'key'   => 'instagram',
                'value' => 'https://instagram.com',
            ],
            [
                'key'   => 'twitter',
                'value' => 'https://twitter.com',
            ],
            [
                'key'   => 'bank_name',
                'value' => 'بنك فلسطين',
            ],
            [
                'key'   => 'bank_account_number',
                'value' => '9999-0000-0000-0001',
            ],
            [
                'key'   => 'bank_iban',
                'value' => 'PS00PALS000000000000000000001',
            ],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(
                ['key' => $setting['key']],
                ['value' => $setting['value']]
            );
        }
    }
}
