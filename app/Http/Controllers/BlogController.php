<?php

namespace App\Http\Controllers;

use App\Http\Requests\PostRequest;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManagerStatic as Image;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string)$request->get('q'));
        $posts = Post::query()
            ->when($q, fn($builder) => $builder->where('title', 'like', "%{$q}%")
                                               ->orWhere('content', 'like', "%{$q}%"))
            ->with('user')
            ->latest()
            ->paginate(6)
            ->withQueryString();

        return view('blog.index', compact('posts', 'q'));
    }

    public function show(Post $post)
    {
        return view('blog.show', compact('post'));
    }

    public function create()
    {
        return view('blog.create');
    }

    public function store(PostRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = Auth::id();

        if ($request->hasFile('image')) {
            $data['image'] = $this->processImage($request->file('image'));
        }

        Post::create($data);

        return redirect()->route('blog.index')->with('success', 'Пост создан.');
    }

    public function edit(Post $post)
    {
        $this->authorize('update', $post);
        return view('blog.edit', compact('post'));
    }

    public function update(PostRequest $request, Post $post)
    {
        $this->authorize('update', $post);
        $data = $request->validated();

        if ($request->hasFile('image')) {
            if ($post->image) {
                Storage::disk('public')->delete($post->image);
            }
            $data['image'] = $this->processImage($request->file('image'));
        }

        $post->update($data);

        return redirect()->route('blog.show', $post)->with('success', 'Пост обновлён.');
    }

    public function destroy(Post $post)
    {
        $this->authorize('delete', $post);

        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }

        $post->delete();

        return redirect()->route('blog.index')->with('success', 'Пост удалён.');
    }

    private function processImage($uploaded)
    {
        $path = 'images/posts/' . uniqid('', true) . '.jpg';

        // Создаём каталог, если его нет
        Storage::disk('public')->makeDirectory('images/posts');

        // Читаем, обрезаем (центр) до 1200x630 и сжимаем
        $image = Image::make($uploaded->getRealPath())
            ->orientate()
            ->fit(1200, 630, function ($constraint) {
                $constraint->upsize();
            })
            ->encode('jpg', 85);

        Storage::disk('public')->put($path, (string) $image);

        return $path; // хранится относительно диска 'public'
    }
}
