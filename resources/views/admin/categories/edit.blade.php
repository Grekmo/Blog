@extends('layouts.admin-master')

@section('content')
<div class="container-fluid">

    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);"> {{ __('Home') }} </a></li>
                        <li class="breadcrumb-item"><a href="javascript: void(0);">{{ __('Categories') }}</a></li>
                        <li class="breadcrumb-item active"> {{ __('Liste Categories') }}  </li>
                    </ol>
                </div>
                <h4 class="page-title">{{ __('Create Category') }}</h4>
            </div>
        </div>
    </div>


    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="header-title"> {{ __('Edit Category') }} </h4>
                    <hr>

                    <form  @if($errors->any()) class="was-validated" @endif action="{{ url('admin/update-category/'.$category->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="simpleinput" class="form-label"> {{ __('Name') }} </label>
                            <input @error('name') required @enderror type="text" id="simpleinput" value="{{ $category->name }}" name="name" class="form-control">

                            @error('name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                            
                        </div>
                        <button type="submit" class="btn btn-primary"> {{ __('Update') }} </button>

                    </form>
            

                </div> <!-- end card body-->
            </div> <!-- end card -->
        </div><!-- end col-->
    </div>

   
</div>

@endsection