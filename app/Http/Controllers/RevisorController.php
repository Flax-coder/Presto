<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Artisan;
use App\Mail\BecomeRevisor;
use Illuminate\Http\Request;
use App\Models\Article;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class RevisorController extends Controller
{
    public function index()
    {
        $article_to_check = Article::where('is_accepted', null)->first();
        $article_accepted = Article::where('is_accepted', true)->get();
        $article_rejected = Article::where('is_accepted', false)->get();
        return view('revisor.index', compact('article_to_check'), compact('article_accepted'), compact('article_rejected'));
    }

    public function accept(Article $article)
    {
        $article->setAccepted(true);
        return redirect()->back()->with('message', "Hai accettato l'articolo $article->title");
    }

    public function reject(Article $article)
    {
        $article->setAccepted(false);
        return redirect()->back()->with('message', "Hai rifiutato l'articolo $article->title");
    }

    public function undo(Article $article)
    {
        $article->setAccepted(null);
        return redirect()->back()->with('message', "L'articolo $article->title è ora in attesa di accettazione");
    }

    public function becomeRevisor()
    {
        Mail::to('admin@presto.it')->send(new BecomeRevisor(Auth::user()));
        return redirect()->route('homepage')->with('message', 'Complimenti, hai richiesto di diventare Revisor');
    }

    public function makeRevisor(User $user)
    {
        Artisan::call('app:make-user-revisor', ['email' => $user->email]);
        return redirect()->back();
    }
}
