@extends('layouts.admin-master')

@section('content')

<div class="container-fluid">

    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);"> {{ __('Home') }} </a></li>
                        <li class="breadcrumb-item"><a href="javascript: void(0);">{{ __('Users') }}</a></li>
                        <li class="breadcrumb-item active"> {{ __('Liste Posts') }}  </li>
                    </ol>
                </div>
                <h4 class="page-title">{{ __('Create User') }}</h4>
            </div>
        </div>
    </div>


    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="header-title"> {{ __('Users') }} </h4>
                    <hr>
                    
                    <div class="col-lg-6">
                        <form @if ($errors->any()) class="was-validated" @endif action='{{ url('admin/save-user') }}' method="POST" >
                            @csrf
                            <div class="mb-3">
                                <label for="simpleinput" class="form-label">First Name</label>
                                <input @error('firstname') required @enderror type="text" id="simpleinput" name="firstname" class="form-control">

                                @error('firstname')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror

                            </div>
                    
                            <div class="mb-3">
                                <label for="simpleinput" class="form-label">Last Name</label>
                                <input @error('lastname') required @enderror type="text" id="simpleinput" class="form-control" name="lastname">

                                @error('lastname')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror

                            </div>
                    
                            <div class="mb-3">
                                <label for="example-email" class="form-label">Email</label>
                                <input @error('email') required @enderror type="email" id="example-email" name="email" class="form-control" placeholder="Email">

                                @error('email')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror

                            </div>
                    
                            <button type="submit" class="btn btn-primary">{{ __('Enregistrer') }}</button>
                    
                        </form>
                    </div>
            

                </div> <!-- end card body-->
            </div> <!-- end card -->
        </div><!-- end col-->
    </div>

   
</div>

@endsection