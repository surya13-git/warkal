<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\GalleryRequest;
use App\Models\Gallery;
use App\Services\ImageUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function __construct(private readonly ImageUploadService $images) {}

    public function index(): View
    {
        return view('admin.galleries.index', [
            'galleries' => Gallery::query()->ordered()->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.galleries.create', [
            'gallery' => new Gallery(['is_active' => true, 'sort_order' => 0]),
        ]);
    }

    public function store(GalleryRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['image', 'remove_image']);

        $stored = $this->images->store($request->file('image'), 'galleries');

        $data['image_path'] = $stored->path;

        Gallery::query()->create($data);

        return redirect()
            ->route('admin.galleries.index')
            ->with('status', 'Foto berhasil ditambahkan ke galeri.');
    }

    public function edit(Gallery $gallery): View
    {
        return view('admin.galleries.edit', [
            'gallery' => $gallery,
        ]);
    }

    public function update(GalleryRequest $request, Gallery $gallery): RedirectResponse
    {
        $data = $request->safe()->except(['image', 'remove_image']);

        if ($request->hasFile('image')) {
            $this->images->delete($gallery->image_path);

            $stored = $this->images->store($request->file('image'), 'galleries');

            $data['image_path'] = $stored->path;
        } elseif ($request->boolean('remove_image')) {
            $this->images->delete($gallery->image_path);

            $data['image_path'] = null;
            $data['image_alt'] = null;
        }

        $gallery->update($data);

        return redirect()
            ->route('admin.galleries.index')
            ->with('status', 'Foto galeri berhasil diperbarui.');
    }

    public function destroy(Gallery $gallery): RedirectResponse
    {
        $this->images->delete($gallery->image_path);

        $gallery->delete();

        return redirect()
            ->route('admin.galleries.index')
            ->with('status', 'Foto berhasil dihapus dari galeri.');
    }
}
