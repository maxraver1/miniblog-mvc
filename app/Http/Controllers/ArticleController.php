<?php

namespace App\Http\Controllers;

use App\Models\Article;
// s tell the controller to fetch articles from the database.
use Illuminate\Support\Facades\Auth;

use Illuminate\Http\Request;

class ArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $articles = Article::latest()->paginate(5); // Fetch all articles from the database
        return view('articles.index', compact('articles')); // Pass articles to the view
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
        'title' => 'required|max:255',
        'content' => 'required',
    ]);

    Article::create([
        'title' => $request->title,
        
        // 2. Use input() to fix the "protected member" error
        'content' => $request->input('content'), 

        // 3. Use Auth::id() to fix the "undefined function" warning
        'user_id' => Auth::id(), 
    ]);

    return redirect()->route('articles.index')->with('success', 'Article created successfully!');
}
    /**
     * Display the specified resource.
     */
  public function show(string $id)
    {
        // Find the article by ID, or show a 404 error if not found
        $article = Article::findOrFail($id);

        return view('articles.show', compact('article'));
    }
    /**
     * Show the form for editing the specified resource.
     */
   public function edit(string $id)
    {
        $article = Article::findOrFail($id);

        // SECURITY CHECK: Rule 17
        // If the logged-in user is NOT the owner, stop them.
        if ($article->user_id !== \Illuminate\Support\Facades\Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        return view('articles.edit', compact('article'));
    }

    public function update(Request $request, string $id)
    {
        $article = Article::findOrFail($id);

        // SECURITY CHECK: Rule 17 (Again, just to be safe)
        if ($article->user_id !== \Illuminate\Support\Facades\Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        // Validate
        $request->validate([
            'title' => 'required|max:255',
            'content' => 'required',
        ]);

        // Update
        $article->update([
            'title' => $request->title,
            'content' => $request->input('content'),
        ]);

        return redirect()->route('articles.show', $article->id)->with('success', 'Article updated!');
    }

    /**
     * Update the specified resource in storage.
     */
   
    /**
     * Remove the specified resource from storage.
     */
   public function destroy(string $id)
    {
        $article = Article::findOrFail($id);

        // SECURITY CHECK: Rule 17
        if ($article->user_id !== \Illuminate\Support\Facades\Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        // Delete
        $article->delete();

        return redirect()->route('articles.index')->with('success', 'Article deleted successfully.');
    }
}
