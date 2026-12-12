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
            SiteSetting::INSTAGRAM => 'https://www.instagram.com/warkopkali_majenang?utm_source=ig_web_button_share_sheet&cnvx=ZDNlZDc0MzIxNw==',
            SiteSetting::MAPS_URL => 'https://www.google.com/maps/search/?api=1&query=PQ24%2BV39%2C+Cigobang%2C+Jenang%2C+Majenang%2C+Cilacap',
            SiteSetting::MAPS_EMBED_URL => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15829.990803110828!2d108.74492211738281!3d-7.297843099999997!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6f7f005c21baef%3A0x7355fa39af23eb80!2sWARKOP%20KALI%20MAJENANG!5e0!3m2!1sid!2sid!4v1795183807398!5m2!1sid!2sid',
            SiteSetting::META_TITLE => 'Warkop Kali Majenang — Kedai Kopi di Majenang',
            SiteSetting::META_DESCRIPTION => 'Kedai kopi di Majenang, Cilacap. Buka Senin–Sabtu 08.00–00.00 dan Minggu 13.30–00.00. Lihat menu, jam buka, dan lokasi Warkop Kali Majenang.',
            SiteSetting::ABOUT_TEXT => 'Warkop Kali Majenang adalah kedai kopi di Majenang yang menyeduh kopi dengan tenang dan menyajikan ruang untuk berlama-lama. Datang untuk kopi, tinggal untuk cerita.',
            SiteSetting::HERO_IMAGE_PATH => null,
            SiteSetting::HERO_IMAGE_MOBILE_PATH => null,
            SiteSetting::HERO_IMAGE_ALT => 'Suasana bar Warkop Kali Majenang dengan lampu hangat dan mesin espresso',
            SiteSetting::LOGO_PATH => null,
            SiteSetting::FAVICON_PATH => null,
            SiteSetting::FOOTER_TEXT => 'Dibuat untuk dinikmati pelan-pelan.',
            SiteSetting::IS_TEMPORARILY_CLOSED => '0',
            SiteSetting::CLOSED_NOTE => null,
            SiteSetting::DELIVERY_FEE => '0',
        ];

        foreach ($settings as $key => $value) {
            SiteSetting::put($key, $value);
        }
    }
}
