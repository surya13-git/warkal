<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    /**
     * Seed the store profile settings.
     */
    public function run(): void
    {
        $settings = [
            SiteSetting::STORE_NAME => 'Warkop Kali Majenang',
            SiteSetting::TAGLINE => 'Ngopi santai, cerita panjang.',
            SiteSetting::ADDRESS => 'PQ24+V39, Cigobang, Jenang, Kec. Majenang, Kabupaten Cilacap, Jawa Tengah 53257',
            SiteSetting::PLUS_CODE => 'PQ24+V39',
            SiteSetting::WHATSAPP => null,
            SiteSetting::PHONE => null,
            SiteSetting::EMAIL => null,
            SiteSetting::INSTAGRAM => null,
            SiteSetting::MAPS_URL => 'https://www.google.com/maps/search/?api=1&query=PQ24%2BV39%2C+Cigobang%2C+Jenang%2C+Majenang%2C+Cilacap',
            SiteSetting::MAPS_EMBED_URL => 'https://www.google.com/maps?q=PQ24%2BV39%2C+Cigobang%2C+Jenang%2C+Majenang%2C+Cilacap&output=embed',
            SiteSetting::META_TITLE => 'Warkop Kali Majenang — Kedai Kopi di Majenang',
            SiteSetting::META_DESCRIPTION => 'Kedai kopi di Majenang, Cilacap. Buka Senin–Sabtu 08.00–00.00 dan Minggu 13.30–00.00. Lihat menu, jam buka, dan lokasi Warkop Kali Majenang.',
            SiteSetting::ABOUT_TEXT => 'Warkop Kali Majenang adalah kedai kopi di Majenang yang menyeduh kopi dengan tenang dan menyajikan ruang untuk berlama-lama. Datang untuk kopi, tinggal untuk cerita.',
            SiteSetting::HERO_IMAGE_PATH => null,
            SiteSetting::HERO_IMAGE_ALT => 'Suasana bar Warkop Kali Majenang dengan lampu hangat dan mesin espresso',
            SiteSetting::LOGO_PATH => null,
            SiteSetting::FAVICON_PATH => null,
            SiteSetting::FOOTER_TEXT => 'Dibuat untuk dinikmati pelan-pelan.',
            SiteSetting::IS_TEMPORARILY_CLOSED => '0',
            SiteSetting::CLOSED_NOTE => null,
        ];

        foreach ($settings as $key => $value) {
            SiteSetting::put($key, $value);
        }
    }
}
