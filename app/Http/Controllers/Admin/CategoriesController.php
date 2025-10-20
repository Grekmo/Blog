<?php

namespace App\Http\Controllers\Admin;

use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\admin\CategoryFormRequest;

class CategoriesController extends Controller
{
    public function index() {

        $categories = Category::all();
        return view('admin.categories.index', compact('categories'));
    }

    public function create() {

        return view('admin.categories.create');
    }

    public function store(CategoryFormRequest $request) {

        $data = $request->validated();

        $category = new Category;
        $category->name = $data['name'];
        $category->save();
        echo $category->id;
    }

    public function destroy($id) {
        
        $posts = Post::where('category_id', $id)->get();
        foreach ($posts as $post) {
            $posts->delete();
        }
        Category::destroy($id);
       // return redirect('categories')->with('message', 'Category deleted successfuly');
    }

    public function edit($id) {

        $category = Category::find($id);
        return view('admin.categories.edit', compact('category'));
    }

    public function update(CategoryFormRequest $request, $id) {

        $data = $request->validated();
        $category = Category::find($id);
        
        $category->update($request->input());
        return redirect('categories')->with('message','Category Has been Modified');
    }
}
