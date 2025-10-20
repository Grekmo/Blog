@extends('layouts.admin-master')

@section('content')
<div class="container-fluid">

    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);"> {{ __('Home') }} </a></li>
                        <li class="breadcrumb-item"><a href="javascript: void(0);">{{ __('Tags') }}</a></li>
                        <li class="breadcrumb-item active"> {{ __('Liste Tags') }}  </li>
                    </ol>
                </div>
                <h4 class="page-title">{{ __('Create Tag') }}</h4>
            </div>
        </div>
    </div>


    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="header-title"> {{ __('Tags') }} </h4>
                    <hr>

                    <form  @if($errors->any()) class="was-validated" @endif action="{{ url('admin/save-tag') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="simpleinput" class="form-label"> {{ __('Name') }} </label>
                            <input  @error('name') required @enderror type="text" id="simpleinput" placeholder="Nike" name="name" class="form-control">

                            @error('name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>
                        <button type="submit" class="btn btn-primary"> {{ __('Save') }} </button>

                    </form>

                </div> <!-- end card body-->
            </div> <!-- end card -->
        </div><!-- end col-->
    </div>

   
</div>
@endsection