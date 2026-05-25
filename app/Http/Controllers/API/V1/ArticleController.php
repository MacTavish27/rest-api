<?php

namespace App\Http\Controllers\API\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\ArticleCollection;
use App\Http\Resources\V1\ArticleResource;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return new ArticleCollection(Article::all());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => ['required', 'max:255', 'unique:articles,title'],
            'body'  => ['required', 'min:5'],
        ]);

        $article = Article::create([
            'title' => $request->input('title'),
            'body'  => $request->input('body'),
            'slug'  => str()->slug($request->input('title')),
            'author_id' => auth()->id() ?? 1,
        ]);

        return (new ArticleResource($article))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Article $article)
    {
        return (new ArticleResource($article))
            ->response()
            ->setStatusCode(200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Article $article)
    {
        $request->validate([
            'title' => ['sometimes', 'max:255', Rule::unique('articles')->ignore($article->title(), 'title')],
            'body'  => ['required', 'min:5'],
        ]);

        $article->update([
            'title' => $request->input('title'),
            'body'  => $request->input('body'),
            'slug'  => str()->slug($request->input('title')),
            'author_id' => auth()->id() ?? 1,
        ]);


        return (new ArticleResource($article))
            ->response()
            ->setStatusCode(200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Article $article)
    {
        $article->delete();

        return response()->json(null, 204);
    }
}
