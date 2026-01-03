<?php

namespace App\Http\Controllers;

// use Illuminate\Http\Request;
use App\Todo;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    public function index()
    {
        $todo = new Todo();
        $todos = $todo->all();
        // dd($todos);

        return view('todo.index', ['todos' => $todos]);
    }

    public function create()
    {
        // TODO: 第1引数を指定
        return view('todo.create');
        // dd('新規作成画面のルート実行！');
    }

    public function store(Request $request)
    {
        $inputs = $request->all();
        dd($inputs);
        // $content = $request->input('content'); 
        // 1. todosテーブルの1レコードを表すTodoクラスをインスタンス化
        $todo = new Todo(); 
        // 2. Todoインスタンスのカラム名のプロパティに保存したい値を代入
        $todo->fill($inputs);
        // 3. Todoインスタンスの`->save()`を実行してオブジェクトの状態をDBに保存するINSERT文を実行
        $todo->save();
        return redirect()->route('todo.index');
    }
}



