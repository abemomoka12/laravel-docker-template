<?php

namespace App\Http\Controllers;

use App\Http\Requests\TodoRequest;
use App\Todo;
// use Illuminate\Http\Request;

class TodoController extends Controller
{
    private $todo;

    public function __construct(Todo $todo)
    {
        $this->todo = $todo;
    }



    public function index()
    {
        // 削除：$todo = new Todo();

        $todos = $this->todo->all();
        // 旧：$todos = $todo->all();
        // dd($todos);

        return view('todo.index', ['todos' => $todos]);
    }



    public function create()
    {
        return view('todo.create');
        // dd('新規作成画面のルート実行！');
    }



    public function store(TodoRequest $request)
    {

        $inputs = $request->all();
        // dd($inputs);
        // 旧：$todo = new Todo(); 

        $this->todo->fill($inputs);
        // 旧：$todo->fill($inputs);

        $this->todo->save();
        // 旧：$todo->save();
        // オブジェクトの状態をDBに保存するinsert文を実行

        return redirect()->route('todo.index');
    }



    public function show($id)
    {
        // dd($id);
        // 削除：$model = new Todo();

        $todo = $this->todo->find($id);
        // 旧：$todo = $model->find($id);

        return view('todo.show', ['todo' => $todo]);
    }



    public function edit($id)
    {
        $todo = $this->todo->find($id);
        // TODO: 編集対象のレコードの情報を持つTodoモデルのインスタンスを取得

        // dd($todo);
        return view('todo.edit', ['todo' => $todo]);
        
    }



    public function update(TodoRequest $request, $id) 
    // 第1引数: リクエスト情報の取得　第2引数: ルートパラメータの取得
    {
        $inputs = $request->all();
        // TODO: リクエストされた値を取得
        // dd($inputs);
        $todo = $this->todo->find($id);

        $todo->fill($inputs)->save();
        // オブジェクトの状態をDBに保存するupdate文を実行

        return redirect()->route('todo.show', $todo->id);
    }
    


    public function delete($id)
    {
        // dd('削除のルート実行！');
        $todo = $this->todo->find($id);
        // TODO: 削除対象のレコードの情報を持つTodoモデルのインスタンスを取得

        $todo->delete();

        return redirect()->route('todo.index');

    }

}



