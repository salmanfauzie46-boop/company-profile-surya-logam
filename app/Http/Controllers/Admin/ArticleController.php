<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    use HandlesUpload;

    public function index()
    {
        return view('admin.articles.index', ['articles' => Article::latest('id')->paginate(10)]);
    }

    public function create()
    {
        return view('admin.articles.form', ['article' => new Article()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = $this->uniqueSlug(Article::class, $data['title']);

        if ($request->hasFile('image')) {
            $data['image'] = $this->upload($request->file('image'));
        }

        Article::create($data);

        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil ditambahkan.');
    }

    public function edit(Article $article)
    {
        return view('admin.articles.form', ['article' => $article]);
    }

    public function update(Request $request, Article $article)
    {
        $data = $this->validated($request);
        $data['slug'] = $this->uniqueSlug(Article::class, $data['title'], $article->id);

        if ($request->hasFile('image')) {
            $this->removeFile($article->image);
            $data['image'] = $this->upload($request->file('image'));
        }

        $article->update($data);

        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil diubah.');
    }

    public function destroy(Article $article)
    {
        $this->removeFile($article->image);
        $article->delete();

        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'content' => ['required', 'string', 'min:20'],
            'image' => array_merge(['nullable'], $this->imageRules),
        ], $this->messages, $this->names);

        unset($data['image']);

        return $data;
    }
}
