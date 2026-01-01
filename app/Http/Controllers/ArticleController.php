<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;


class ArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function __construct()
    {
        // View
        $this->middleware('permission:view articles')->only('index');

        // Create
        $this->middleware('permission:create articles')->only(['create', 'store']);

        // Edit
        $this->middleware('permission:edit articles')->only(['edit', 'update']);

        // Delete
        $this->middleware('permission:delete articles')->only('destroy');

        // Manager override
        $this->middleware('role:admin|staff');
    }

    public function index()
    {
        $articles = Article::orderBy('created_at', 'desc')->paginate(10);
        return view('articles.index', compact('articles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('articles.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|unique:articles,title',
            'author' => 'required',
        ]);

        $article = new Article([
            'title' => $request->get('title'),
            'content' => $request->get('content'),
            'author' => $request->get('author'),
        ]);
        $article->save();
        if ($article) {
            return redirect()->route('articles.index')->with('success', 'Article created successfully.');
        } else {
            return back()->with('error', 'Failed to create the article. Please try again.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $article = Article::findOrFail($id);
        return view('articles.edit', compact('article'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'title' => 'required|unique:articles,title,' . $id,
            'author' => 'required',
        ]);

        $article = Article::findOrFail($id);
        $article->title = $request->get('title');
        $article->content = $request->get('content');
        $article->author = $request->get('author');
        $article->save();   
        if ($article) {
            return redirect()->route('articles.index')->with('success', 'Article updated successfully.');
        } else {
            return back()->with('error', 'Failed to update the article. Please try again.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $article = Article::findOrFail($id);
        $article->delete();
        return redirect()->route('articles.index')->with('success', 'Article deleted successfully.');
    }
}
