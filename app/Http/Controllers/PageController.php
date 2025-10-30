<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;


class PageController extends Controller
{
    public function homepage(){
        
        $articles = Article::where('is_accepted', true)->take(8)->orderBy('created_at','desc')->get();
        return view('homepage', compact('articles'));
    } 
    
    public function searchArticles(Request $request)
    {
        $query = $request->input('query');
        $articles = Article::search($query)->where('is_accepted', true)->paginate(10);
        return view('article.searched', ['articles' => $articles,'query' => $query]);
    }

    public function setLanguage($lang)
    {
        session()->put('locale', $lang);
        return redirect()->back();
    }
}
