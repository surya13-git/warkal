<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Gallery;
use App\Models\Menu;
use App\Models\OpeningHour;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminContentTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        $this->admin = User::factory()->create(['email' => 'admin@warkopkali.test']);
        $this->actingAs($this->admin);
    }

    public function test_admin_can_create_a_category_with_an_automatic_slug(): void
    {
        $this->post(route('admin.categories.store'), [
            'name' => 'Kopi Susu',
            'description' => 'Racikan kopi susu.',
            'sort_order' => 2,
            'is_active' => '1',
        ])->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('categories', [
            'name' => 'Kopi Susu',
            'slug' => 'kopi-susu',
            'is_active' => true,
        ]);
    }

    public function test_category_slug_must_be_unique(): void
    {
        Category::factory()->create(['slug' => 'kopi']);

        $this->post(route('admin.categories.store'), [
            'name' => 'Kopi',
            'slug' => 'kopi',
        ])->assertSessionHasErrors('slug');
    }

    public function test_category_with_menus_cannot_be_deleted(): void
    {
        $category = Category::factory()->create();
        Menu::factory()->create(['category_id' => $category->id]);

        $this->delete(route('admin.categories.destroy', $category))
            ->assertSessionHasErrors('category');

        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }

    public function test_admin_can_create_a_menu_with_a_webp_image_and_thumbnail(): void
    {
        $category = Category::factory()->create();

        $this->post(route('admin.menus.store'), [
            'category_id' => $category->id,
            'name' => 'Kopi Susu Spesial',
            'price' => '19000',
            'short_description' => 'Manis pas.',
            'is_available' => '1',
            'image' => $this->fakeImage('jpg'),
            'image_alt' => 'Segelas kopi susu di meja kayu',
        ])->assertRedirect(route('admin.menus.index'));

        $menu = Menu::query()->where('slug', 'kopi-susu-spesial')->firstOrFail();

        $this->assertStringEndsWith('.webp', (string) $menu->image_path);
        Storage::disk('public')->assertExists($menu->image_path);
        Storage::disk('public')->assertExists(str_replace('.webp', '-thumb.webp', $menu->image_path));

        $this->assertSame([], array_filter(
            Storage::disk('public')->allFiles(),
            fn (string $file): bool => ! str_ends_with($file, '.webp'),
        ));
    }

    public function test_menu_image_alt_is_required_when_a_photo_is_uploaded(): void
    {
        $category = Category::factory()->create();

        $this->post(route('admin.menus.store'), [
            'category_id' => $category->id,
            'name' => 'Latte',
            'price' => '22000',
            'image' => $this->fakeImage('png'),
        ])->assertSessionHasErrors('image_alt');
    }

    public function test_svg_upload_is_rejected(): void
    {
        $category = Category::factory()->create();

        $this->post(route('admin.menus.store'), [
            'category_id' => $category->id,
            'name' => 'Ikon',
            'price' => '10000',
            'image' => UploadedFile::fake()->createWithContent('icon.svg', '<svg xmlns="http://www.w3.org/2000/svg"></svg>'),
            'image_alt' => 'Ikon',
        ])->assertSessionHasErrors('image');
    }

    public function test_image_larger_than_the_dimension_limit_is_rejected(): void
    {
        $category = Category::factory()->create();

        $this->post(route('admin.menus.store'), [
            'category_id' => $category->id,
            'name' => 'Terlalu besar',
            'price' => '10000',
            'image' => $this->fakeImage('jpg', 6001, 12),
            'image_alt' => 'Gambar lebar',
        ])->assertSessionHasErrors('image');
    }

    public function test_gif_is_converted_using_its_first_frame(): void
    {
        $category = Category::factory()->create();

        $this->post(route('admin.menus.store'), [
            'category_id' => $category->id,
            'name' => 'Gif Menu',
            'price' => '15000',
            'image' => $this->fakeImage('gif'),
            'image_alt' => 'Gambar gif',
        ])->assertRedirect(route('admin.menus.index'));

        $menu = Menu::query()->where('slug', 'gif-menu')->firstOrFail();

        $this->assertStringEndsWith('.webp', (string) $menu->image_path);
        Storage::disk('public')->assertExists($menu->image_path);
    }

    public function test_replacing_a_menu_image_deletes_the_old_files(): void
    {
        $category = Category::factory()->create();

        $this->post(route('admin.menus.store'), [
            'category_id' => $category->id,
            'name' => 'Americano',
            'price' => '15000',
            'image' => $this->fakeImage('jpg'),
            'image_alt' => 'Americano',
        ]);

        $menu = Menu::query()->where('slug', 'americano')->firstOrFail();
        $oldPath = $menu->image_path;
        $oldThumb = str_replace('.webp', '-thumb.webp', $oldPath);

        $this->put(route('admin.menus.update', $menu), [
            'category_id' => $category->id,
            'name' => 'Americano',
            'price' => '16000',
            'image' => $this->fakeImage('png'),
            'image_alt' => 'Americano baru',
        ])->assertRedirect(route('admin.menus.index'));

        $menu->refresh();

        $this->assertNotSame($oldPath, $menu->image_path);
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertMissing($oldThumb);
        Storage::disk('public')->assertExists($menu->image_path);
    }

    public function test_removing_a_menu_image_keeps_the_menu_without_a_photo(): void
    {
        $category = Category::factory()->create();

        $this->post(route('admin.menus.store'), [
            'category_id' => $category->id,
            'name' => 'Espresso',
            'price' => '12000',
            'image' => $this->fakeImage('jpg'),
            'image_alt' => 'Espresso',
        ]);

        $menu = Menu::query()->where('slug', 'espresso')->firstOrFail();

        $this->put(route('admin.menus.update', $menu), [
            'category_id' => $category->id,
            'name' => 'Espresso',
            'price' => '12000',
            'remove_image' => '1',
        ])->assertRedirect(route('admin.menus.index'));

        $menu->refresh();

        $this->assertNull($menu->image_path);
        $this->assertNull($menu->image_alt);
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_deleting_a_menu_removes_its_image_files(): void
    {
        $category = Category::factory()->create();

        $this->post(route('admin.menus.store'), [
            'category_id' => $category->id,
            'name' => 'Matcha',
            'price' => '24000',
            'image' => $this->fakeImage('webp'),
            'image_alt' => 'Matcha latte',
        ]);

        $menu = Menu::query()->where('slug', 'matcha')->firstOrFail();

        $this->delete(route('admin.menus.destroy', $menu))
            ->assertRedirect(route('admin.menus.index'));

        $this->assertDatabaseMissing('menus', ['id' => $menu->id]);
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_admin_can_upload_a_gallery_photo_with_alt_text(): void
    {
        $this->post(route('admin.galleries.store'), [
            'title' => 'Suasana bar',
            'image' => $this->fakeImage('bmp'),
            'image_alt' => 'Bar kopi dengan lampu hangat',
            'is_active' => '1',
        ])->assertRedirect(route('admin.galleries.index'));

        $gallery = Gallery::query()->firstOrFail();

        $this->assertStringEndsWith('.webp', (string) $gallery->image_path);
        $this->assertSame('Bar kopi dengan lampu hangat', $gallery->image_alt);
        Storage::disk('public')->assertExists($gallery->image_path);
    }

    public function test_gallery_requires_an_image_on_create(): void
    {
        $this->post(route('admin.galleries.store'), [
            'title' => 'Tanpa foto',
            'image_alt' => 'Tanpa foto',
        ])->assertSessionHasErrors('image');
    }

    public function test_deleting_a_gallery_photo_removes_the_files(): void
    {
        $this->post(route('admin.galleries.store'), [
            'title' => 'Foto',
            'image' => $this->fakeImage('jpg'),
            'image_alt' => 'Foto',
        ]);

        $gallery = Gallery::query()->firstOrFail();

        $this->delete(route('admin.galleries.destroy', $gallery))
            ->assertRedirect(route('admin.galleries.index'));

        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_admin_can_update_settings_and_upload_webp_brand_images(): void
    {
        $this->put(route('admin.settings.update'), [
            'store_name' => 'Warkop Kali Majenang',
            'tagline' => 'Ngopi santai.',
            'address' => 'Majenang, Cilacap',
            'whatsapp' => '0812-3456-7890',
            'hero_image' => $this->fakeImage('jpg'),
            'hero_image_alt' => 'Suasana kedai',
            'logo' => $this->fakeImage('png'),
            'favicon' => $this->fakeImage('png'),
            'delivery_fee' => 7500,
            'is_temporarily_closed' => '1',
            'closed_note' => 'Libur nasional',
        ])->assertRedirect(route('admin.settings.edit'));

        $hero = SiteSetting::get(SiteSetting::HERO_IMAGE_PATH);
        $logo = SiteSetting::get(SiteSetting::LOGO_PATH);
        $favicon = SiteSetting::get(SiteSetting::FAVICON_PATH);

        foreach ([$hero, $logo, $favicon] as $path) {
            $this->assertNotNull($path);
            $this->assertStringEndsWith('.webp', (string) $path);
            Storage::disk('public')->assertExists((string) $path);
        }

        $this->assertSame('1', SiteSetting::get(SiteSetting::IS_TEMPORARILY_CLOSED));
        $this->assertSame('Libur nasional', SiteSetting::get(SiteSetting::CLOSED_NOTE));
        $this->assertSame('7500', SiteSetting::get(SiteSetting::DELIVERY_FEE));

        $this->get('/')->assertSeeText('Tutup sementara — Libur nasional');
    }

    public function test_temporary_closure_requires_a_note(): void
    {
        $this->put(route('admin.settings.update'), [
            'store_name' => 'Warkop Kali Majenang',
            'address' => 'Majenang',
            'delivery_fee' => 0,
            'is_temporarily_closed' => '1',
        ])->assertSessionHasErrors('closed_note');
    }

    public function test_settings_reject_unsafe_maps_urls(): void
    {
        $this->put(route('admin.settings.update'), [
            'store_name' => 'Warkop Kali Majenang',
            'address' => 'Majenang',
            'delivery_fee' => 0,
            'maps_url' => 'javascript:alert(1)',
            'maps_embed_url' => 'https://example.com/embed',
        ])->assertSessionHasErrors(['maps_url', 'maps_embed_url']);
    }

    public function test_settings_validate_the_delivery_fee(): void
    {
        $this->get(route('admin.settings.edit'))
            ->assertOk()
            ->assertSeeText('Ongkir antar (Rp)');

        $this->put(route('admin.settings.update'), [
            'store_name' => 'Warkop Kali Majenang',
            'address' => 'Majenang',
        ])->assertSessionHasErrors('delivery_fee');

        $this->put(route('admin.settings.update'), [
            'store_name' => 'Warkop Kali Majenang',
            'address' => 'Majenang',
            'delivery_fee' => -1,
        ])->assertSessionHasErrors('delivery_fee');

        $this->put(route('admin.settings.update'), [
            'store_name' => 'Warkop Kali Majenang',
            'address' => 'Majenang',
            'delivery_fee' => 1000001,
        ])->assertSessionHasErrors('delivery_fee');
    }

    public function test_admin_can_update_opening_hours(): void
    {
        $days = [];

        foreach (range(0, 6) as $day) {
            $days[$day] = [
                'open_time' => $day === 0 ? '13:30' : '08:00',
                'close_time' => '00:00',
            ];

            if ($day === 3) {
                $days[$day]['is_closed'] = '1';
            }
        }

        $this->put(route('admin.hours.update'), ['days' => $days])
            ->assertRedirect(route('admin.hours.edit'));

        $wednesday = OpeningHour::query()->where('day_of_week', 3)->firstOrFail();
        $sunday = OpeningHour::query()->where('day_of_week', 0)->firstOrFail();

        $this->assertTrue($wednesday->is_closed);
        $this->assertNull($wednesday->open_time);
        $this->assertSame('13:30:00', $sunday->open_time);
    }

    public function test_opening_hours_reject_matching_open_and_close_times(): void
    {
        $days = [];

        foreach (range(0, 6) as $day) {
            $days[$day] = [
                'open_time' => '08:00',
                'close_time' => '08:00',
            ];
        }

        $this->put(route('admin.hours.update'), ['days' => $days])
            ->assertSessionHasErrors('days.1.close_time');
    }

    public function test_active_admin_accounts_are_limited_to_five(): void
    {
        User::factory()->count(4)->create();

        $this->post(route('admin.accounts.store'), [
            'name' => 'Admin Baru',
            'email' => 'baru@warkopkali.test',
            'password' => 'password-baru',
            'password_confirmation' => 'password-baru',
            'is_active' => '1',
        ])->assertSessionHasErrors('is_active');

        $this->assertDatabaseMissing('users', ['email' => 'baru@warkopkali.test']);
    }

    public function test_admin_cannot_deactivate_their_own_account(): void
    {
        $this->put(route('admin.accounts.update', $this->admin), [
            'name' => $this->admin->name,
            'email' => $this->admin->email,
        ])->assertSessionHasErrors('is_active');

        $this->assertTrue($this->admin->refresh()->is_active);
    }

    public function test_admin_can_deactivate_another_account(): void
    {
        $other = User::factory()->create();

        $this->put(route('admin.accounts.update', $other), [
            'name' => $other->name,
            'email' => $other->email,
        ])->assertRedirect(route('admin.accounts.index'));

        $this->assertFalse($other->refresh()->is_active);
    }

    public function test_admin_can_change_their_own_password(): void
    {
        $this->put(route('admin.account.update'), [
            'current_password' => 'password',
            'password' => 'password-baru',
            'password_confirmation' => 'password-baru',
        ])->assertRedirect(route('admin.account.edit'));

        $this->assertTrue(Hash::check('password-baru', $this->admin->refresh()->password));
    }

    public function test_changing_password_requires_the_current_password(): void
    {
        $this->put(route('admin.account.update'), [
            'current_password' => 'salah',
            'password' => 'password-baru',
            'password_confirmation' => 'password-baru',
        ])->assertSessionHasErrors('current_password');
    }

    public function test_admin_pages_render_for_an_authenticated_admin(): void
    {
        $category = Category::factory()->create();
        Menu::factory()->create(['category_id' => $category->id]);
        $gallery = Gallery::factory()->create();

        foreach ([
            route('admin.categories.index'),
            route('admin.categories.create'),
            route('admin.categories.edit', $category),
            route('admin.menus.index'),
            route('admin.menus.create'),
            route('admin.menus.edit', Menu::query()->first()),
            route('admin.galleries.index'),
            route('admin.galleries.create'),
            route('admin.galleries.edit', $gallery),
            route('admin.settings.edit'),
            route('admin.hours.edit'),
            route('admin.accounts.index'),
            route('admin.accounts.create'),
            route('admin.accounts.edit', $this->admin),
            route('admin.account.edit'),
        ] as $url) {
            $this->get($url)->assertOk();
        }
    }

    private function fakeImage(string $extension, int $width = 64, int $height = 48): UploadedFile
    {
        $path = tempnam(sys_get_temp_dir(), 'kk');

        $image = imagecreatetruecolor($width, $height);
        imagefill($image, 0, 0, imagecolorallocate($image, 120, 60, 30));

        match ($extension) {
            'jpg', 'jpeg' => imagejpeg($image, $path, 90),
            'png' => imagepng($image, $path),
            'gif' => imagegif($image, $path),
            'bmp' => imagebmp($image, $path),
            'webp' => imagewebp($image, $path, 90),
            'avif' => imageavif($image, $path),
            default => imagejpeg($image, $path, 90),
        };

        imagedestroy($image);

        return new UploadedFile($path, "photo.{$extension}", mime_content_type($path) ?: null, UPLOAD_ERR_OK, true);
    }
}
