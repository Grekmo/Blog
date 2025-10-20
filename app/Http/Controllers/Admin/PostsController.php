<?php

namespace App\Http\Controllers\Admin;

use App\Models\Tag;
use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\admin\PostFormRequest;

class PostsController extends Controller
{
    public function index(){

        $posts = Post::all();
        return view('admin.posts.index', compact('posts'));

    }

    public function  create() {

        $tags = Tag::all();
        $categories = Category::all();
        return view('admin.posts.create', compact('categories','tags'));
    }

    public function store(PostFormRequest $request) {

        $data = $request->validated();

        $filename = 'default.jpg';

        if($request->hasfile('image')) {

            $file = $request->file('image');
            $filename = time().'.'.$file->getClientOriginalExtension();

            // Generate small Thumbnail 100px
            $pathMediumThumb = public_path('uploads/posts/thumbnail/small');
            $img = Image::make($file->path());
            $img->resize(100,100,function ($constraint){
                $constraint->aspectRatio();
            })->save($pathSmallThumb.'/'.$filename);

            // Generate small Thumbnail 368px
            $pathMediumThumb = public_path('uploads/posts/thumbnail/meduim');
            $img = Image::make($file->path());
            $img->resize(368, 368, function ($constraint){
                $constraint->aspectRatio();
            })->save($pathMediumThumb.'/'.$filename);

            // Original Image
            $file->move('uploads/posts/',$filename);
            // $post->image = $filename;

            /*$file = $request->file('image');
            $filename = time().'.'.$file->getClientOriginalExtension();
            $file->move(public_path('uploads/thumbnais'),$filename);*/
        }

        Post::create([
            'title'=>$request->title,
            'content'=>$request->content,
            'status'=>$request->status,
            'category_id'=>$request->category_id,
            'image'=> $filename
        ])->tag()->attach($request->tags);

        /*  $post = new Post;
        $post->title = $data['title'];
        $post->content = $data['content'];
        $post->status = $data['status'];
        $post->save(); */

        return redirect('admin/posts')->with('message', 'Post has been added successfuly');
    }

    public function destroy($id) {

        Post::destroy($id);
        //return redirect('posts')->with('message','Post has been deleted successfuly');
    }

    public function edit($id) {

        $post = Post::find($id);
        $tags = Tag::all();
        $categories = Category::all();

        return view('admin.posts.edit', compact('post','categories','tags'));
    }

    public function update(PostFormRequest $request, $id) {

        $data = $request->validated();
        $filename = 'default.jpg';
        $post = Post::find($id);

        $post->update($request->input());

        if($request->hasfile('image')) {

            $file = $request->file('image');
            $filename = time().'.'.$file->getClientOriginalExtension();

            // Generate small Thumbnail 100px
            $pathMediumThumb = public_path('uploads/posts/thumbnail/small');
            $img = Image::make($file->path());
            $img->resize(100,100,function ($constraint){
                $constraint->aspectRatio();
            })->save($pathSmallThumb.'/'.$filename);

            // Generate small Thumbnail 368px
            $pathMediumThumb = public_path('uploads/posts/thumbnail/meduim');
            $img = Image::make($file->path());
            $img->resize(368, 368, function ($constraint){
                $constraint->aspectRatio();
            })->save($pathMediumThumb.'/'.$filename);

            // Original Image
            $file->move('uploads/posts/',$filename);
            // $post->image = $filename;

            /*$file = $request->file('image');
            $filename = time().'.'.$file->getClientOriginalExtension();
            $file->move(public_path('uploads/thumbnais'),$filename);*/
        }
       
        Post::create([
            'title'=>$request->title,
            'content'=>$request->content,
            'status'=>$request->status,
            'category_id'=>$request->category_id,
            'image'=> $filename
        ])->tag()->attach($request->tags);

        $post->tag()->sync($request->tags);
        return redirect('admin/posts')->with('message','Post has been updated');
    }
}

