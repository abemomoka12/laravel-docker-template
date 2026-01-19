<?php

namespace App\Http\Controllers;

// use Illuminate\Http\Request;
use App\Todo;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    public function __construct(Todo $todo)
    {
        $this->todo = $todo;
    }

    public function index()
    {
        $todo = new Todo();
        $todos = $todo->all();
        // dd($todos);

        return view('todo.index', ['todos' => $todos]);
    }

    public function create()
    {
        return view('todo.create');
        // dd('新規作成画面のルート実行！');
    }

    public function store(Request $request)
    {
        $inputs = $request->all();
        // dd($inputs);
        $todo = new Todo(); 
        $todo->fill($inputs);
        $todo->save();
        return redirect()->route('todo.index');
    }

    public function show($id)
    {
        // dd($id);
        $model = new Todo();
        $todo = $model->find($id);
        return view('todo.show', ['todo' => $todo]);
    }

}



