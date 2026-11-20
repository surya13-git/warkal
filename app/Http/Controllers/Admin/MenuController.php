<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MenuRequest;
use App\Models\Category;
use App\Models\Menu;
use App\Services\ImageUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function __construct(private readonly ImageUploadService $images) {}

    /**
     * List menus with optional search and category filter.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));

        return view('admin.menus.index', [
            'menus' => Menu::query()
                ->with('category')
                ->when($request->filled('kategori'), fn ($query) => $query->where('category_id', $request->integer('kategori')))
                ->when($search !== '', function ($query) use ($search): void {
                    $term = '%'.$search.'%';

                    $query->where(function ($query) use ($term): void {
                        $query->where('name', 'like', $term)
                            ->orWhere('short_description', 'like', $term);
                    });
                })
                ->orderedByCategory()
                ->paginate(15)
                ->withQueryString(),
            'categories' => Category::query()->ordered()->get(),
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('admin.menus.create', [
            'menu' => new Menu([
                'is_available' => true,
                'is_featured' => false,
                'sort_order' => 0,
            ]),
            'categories' => Category::query()->ordered()->get(),
        ]);
    }

    public function store(MenuRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['image', 'remove_image']);

        if ($request->hasFile('image')) {
            $stored = $this->images->store($request->file('image'), 'menus');

            $data['image_path'] = $stored->path;
        }

        Menu::query()->create($data);

        return redirect()
            ->route('admin.menus.index')
            ->with('status', 'Menu berhasil ditambahkan.');
    }

    public function edit(Menu $menu): View
    {
        return view('admin.menus.edit', [
            'menu' => $menu,
            'categories' => Category::query()->ordered()->get(),
        ]);
    }

    public function update(MenuRequest $request, Menu $menu): RedirectResponse
    {
        $data = $request->safe()->except(['image', 'remove_image']);

        if ($request->hasFile('image')) {
            $this->images->delete($menu->image_path);

            $stored = $this->images->store($request->file('image'), 'menus');

            $data['image_path'] = $stored->path;
        } elseif ($request->boolean('remove_image')) {
            $this->images->delete($menu->image_path);

            $data['image_path'] = null;
            $data['image_alt'] = null;
        }

        $menu->update($data);

        return redirect()
            ->route('admin.menus.index')
            ->with('status', 'Menu berhasil diperbarui.');
    }

    public function destroy(Menu $menu): RedirectResponse
    {
        $this->images->delete($menu->image_path);

        $menu->delete();

        return redirect()
            ->route('admin.menus.index')
            ->with('status', 'Menu berhasil dihapus.');
    }
}
