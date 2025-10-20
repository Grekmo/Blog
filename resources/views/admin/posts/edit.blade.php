@extends('layouts.admin-master')

@section('content')
<div class="container-fluid">

    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);"> {{ __('Home') }} </a></li>
                        <li class="breadcrumb-item"><a href="javascript: void(0);">{{ __('Posts') }}</a></li>
                        <li class="breadcrumb-item active"> {{ __('Liste Post') }}  </li>
                    </ol>
                </div>
                <h4 class="page-title">{{ __('Edit Post') }}</h4>
            </div>
        </div>
    </div>


    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="header-title"> {{ __('Edit Post') }} </h4>
                    <hr>

                    <form  @if($errors->any()) class="was-validated" @endif action="{{ url('admin/update-post/'.$post->id) }}" method="POST">
                        @csrf
                        @method('PUT')


                        <div class="mb-3">

                            <label for="simpleinput" class="form-label">Image</label>
                            <input @error('image') required @enderror type="file" id="simpleinput" name="image" class="form-control" >
                            <option value="{{ $post->id }}"> {{ $post->image }} </option>

                        </div>  
                                        
                        <div class="mb-3">
                            <label for="example-select" class="form-label">Category</label>
                            <select class="form-select" id="example-select" name="category_id">

                                <option value=""> Selectionnez </option>

                                @foreach ($categories as $category)

                                    <option {{ $post->category_id == $category->id ? 'selected ' : '' }} value="{{ $category->id }}"> {{ $category->name }} </option>  

                                @endforeach

                            </select>
                        </div>  
                        <div class="mb-3">
                            <label for="example-select" class="form-label">Tag</label>
                            <select class="select2 form-control select2-multiple" name="tags[]" id="simplet" data-toggle="select2" multiple="multiple" data-placeholder="Choose ...">
                                    <option value="">Selectionnez</option>

                                    @foreach ($tags as $tag)

                                        <option value=" {{ $tag->id }} " 

                                            @foreach ($post->tag as $tg)
                                                @if($tg->id == $tag->id)
                                                    {{ 'selected' }}
                                                @endif
                                            @endforeach
                                            
                                            > {{ $tag->name }} </option>

                                    @endforeach    
                            </select>
                        </div>  

                        <div class="mb-3">
                            <label for="simpleinput" class="form-label">Title</label>

                            <input @error('title') required @enderror type="text" value="{{ $post->title }}" id="simpleinput" name="title" class="form-control">

                            @error('title')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror

                        </div>
                
                        <div class="mb-3">
                            <label for="simpleinput" class="form-label">Content</label>
                            <textarea  @error('content') required @enderror class="form-control" id="example-textarea" name="content" rows="5">{{ $post->content }}
                            </textarea>

                            @error('content')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror

                        </div>
                
                        <div class="mt-2">
                            <div class="form-check form-check-inline">
                                <input type="radio" checked id="customRadio3" name="status" class="form-check-input" value="1" {{ $post->status == 1 ? 'checked' : ''}}>
                                <label class="form-check-label" for="customRadio3">Online</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input type="radio" id="customRadio4" name="status" class="form-check-input" value="0" {{ $post->status == 0 ? 'checked' : '' }}>
                                <label class="form-check-label" for="customRadio4">Offline</label>
                            </div>
                            
                        </div>
                        <br>
                        <button type="submit" class="btn btn-primary"> {{ __('Update') }} </button>

                    </form>
            

                </div> <!-- end card body-->
            </div> <!-- end card -->
        </div><!-- end col-->
    </div>

   
</div>

@endsection