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
                    <button type="button" class="btn btn-light mb-2 me-1">Import</button>

                    <h4 class="header-title"> {{ __('Categories') }} </h4>
                    <hr>

                    <form  @if($errors->any()) class="was-validated" @endif action="{{ url('admin/save-category') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="simpleinput" class="form-label"> {{ __('Name') }} </label>
                            <input @error('name') required @enderror type="text" id="simpleinput" placeholder="Sport" name="name" class="form-control">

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

    <input type="radio" onclick="chanel('T')" name="radio" checked> TV 
    <input type="radio" onclick="chanel('I')" name="radio" > Internet
    <br>

    <div id="div-tv"> TV chanel : <input type="text" id="formTV"> </div>
    <div style="display:none" id="div-internet"> Internet Chanel : <input type="text" id="formInternet"> </div>
    <br>

    <input type="text" id="form1">
    <br>
    <input type="checkbox" id="box"> enable devise
    <br>
    <select name="" id="list-devise" disabled>
        <option value="dollar">Dollar</option>
        <option value="euro">Euro</option>
        <option value="dirham">Dirham</option>
    </select>
    <br>
   <button id="btn" onclick="checkMe('JQuery',5)" class="btn btn-primary"> Test JQuery </button>

</div>

@endsection
@section('script')
    <script>

        function chanel(code){

            if(code=='T'){
                $('#div-internet').hide()
                $('#div-tv').fadeIn()
            } else {
                $('#div-tv').hide()
                $('#div-internet').fadeIn()
            }
        }

    
        function checkMe(str,id) {

            console.log("Hello string is : "+ str +" . and id : "+id);
        }

        $('#btn').on('click',function(){

            var form1 = $('#form1').val()
            console.log(form1)
            $('#form1').val("")
        })

        $('#list-devise').on('change',function(){

            var devis = $(this).val()
            console.log(devis)
        })

        $('#box').on('click',function(){

            if( $(this).is(':checked') ){
                $('#list-devise').prop('disabled',false)
            } else {
                $('#list-devise').prop('disabled',true)
            }
        })
        
    </script>
@endsection