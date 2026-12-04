<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    use HandlesUpload;

    public function index()
    {
        return view('admin.galleries.index', ['galleries' => Gallery::latest('id')->paginate(10)]);
    }

    public function create()
    {
        return view('admin.galleries.form', ['gallery' => new Gallery()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            $data['image'] = $this->upload($request->file('image'));
        }

        Gallery::create($data);

        return redirect()->route('admin.galleries.index')->with('success', 'Foto berhasil ditambahkan.');
    }

    public function edit(Gallery $gallery)
    {
        return view('admin.galleries.form', ['gallery' => $gallery]);
    }

    public function update(Request $request, Gallery $gallery)
    {
        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            $this->removeFile($gallery->image);
            $data['image'] = $this->upload($request->file('image'));
        }

        $gallery->update($data);

        return redirect()->route('admin.galleries.index')->with('success', 'Foto berhasil diubah.');
    }

    public function destroy(Gallery $gallery)
    {
        $this->removeFile($gallery->image);
        $gallery->delete();

        return redirect()->route('admin.galleries.index')->with('success', 'Foto berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'image' => array_merge([$request->isMethod('post') ? 'required' : 'nullable'], $this->imageRules),
        ], $this->messages, $this->names);

        unset($data['image']);

        return $data;
    }
}
