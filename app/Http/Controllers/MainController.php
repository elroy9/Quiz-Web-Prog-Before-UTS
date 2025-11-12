<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Writer;
use App\Models\Article;

class MainController extends Controller
{
    //

    public function displayArticleToHome(){
        $articles = Article::all();

        return view('homePage',['articles'=>$articles]);
    }

    public function displayArticleToCategory($category){
        $articles = Article::where('category',$category)->get();

        return view('categoryPage',['articles'=>$articles,'category'=>$category]);
    }

    public function aboutus(){
        return view('aboutUsPage');
    }

    public function detailPage($id){
        $article = Article::with('writer')->findOrFail($id);
        return view('readMorePage', ['article' => $article]);
    }

    public function writers(){
        $writers = Writer::all();
        return view('writersPage', ['writers' => $writers]);
    }

    public function writerdetail($id){
        $writer = Writer::where('id', $id)->first();
        $articles = Article::where('writer_id', $id)->get();

        return view('writerDetailPage', ['writer' => $writer, 'articles' => $articles]);
    }
}
