<?php

namespace App\Http\Controllers\Admin;

use App\Models\Tag;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\admin\TagFormRequest;


class TagsController extends Controller
{
    public function index() {

        $tags = Tag::all();
        return view('admin.tags.index', compact('tags'));
    }

    public function create() {

        return view('admin.tags.create');
    }

    public function store(TagFormRequest $request) {

        $data = $request->validated();

        $tag = new Tag;
        $tag->name = $data['name'];
        $tag->save();
        echo $tag->id;

        //return redirect('admin/tags')->with('message','Tag added successfuly');
    }

    public function destroy($id) {

        Tag::destroy($id);
        //return redirect('admin/tags')->with('message', 'Tag deleted successfuly');
    }

    public function edit($id) {

        $tag = Tag::find($id);
        return view('admin.tags.edit', compact('tag'));
    }

    public  function update(TagFormRequest $request, $id) {

        $data = $request->validated();
        $tag = Tag::find($id);

        $tag->update($request->input());
        return redirect('admin/tags')->with('message', 'Tag has been updated');
    }
}
