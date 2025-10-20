@extends('layouts.admin-master')

@section('content')
    <div class="container-fluid">

        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);"> {{ __('Home') }} </a></li>
                            <li class="breadcrumb-item"><a href="javascript: void(0);"> {{ __('Tags') }} </a></li>
                            <li class="breadcrumb-item active"> {{ __('Liste Tags') }} </li>
                        </ol>
                    </div>
                    <h4 class="page-title"> {{ __('Tags') }} </h4>
                </div>
            </div>
        </div>


        @if (session('message'))
            <div class="alert alert-success"> {{ session('message') }} </div>
        @endif
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row mb-2">
                            <div class="col-sm-4">
                                <a href="" data-bs-toggle="modal" data-bs-target="#login-modal" class="btn btn-danger mb-2"><i class="mdi mdi-plus-circle me-2"></i> {{ __('Add Tag') }} </a>
                            </div>
                            <div class="col-sm-8">
                                <div class="text-sm-end">
                                    <button type="button" class="btn btn-success mb-2 me-1"><i class="mdi mdi-cog-outline"></i></button>
                                    <button type="button" class="btn btn-light mb-2 me-1">Import</button>
                                    <button type="button" class="btn btn-light mb-2">Export</button>
                                </div>
                            </div>
                        </div>
                        <h4 class="header-title"> {{ __('Tags') }} </h4>

                        <table class="table table-centered mb-0"id="table-data">
                           <thead>
                                <tr>
                                    <th>name</th>
                                    <th style="text-align: right;">action</th>
                                </tr>
                           </thead>
                           <tbody>
                                @foreach ($tags as $tag)
                                    <tr id="tg-{{ $tag->id  }}">
                                        <td>{{$tag->name}}</td>
                                        <td style="text-align: right;"> 
                                            <a onclick="pDestroy({{$tag->id}},'{{$tag->name}}')" data-bs-toggle="modal" data-bs-target="#delete-modal">
                                                <i class="dripicons-trash"></i>
                                            </a> 
                                            <a href="{{ url('admin/edit-tag/'.$tag->id ) }}"><i class=" dripicons-document-edit"></i></a> 
                                        </td>
                                    </tr>
                                @endforeach
                           </tbody>
                
                        </table>

                    </div> <!-- end card body-->
                </div> <!-- end card -->
            </div><!-- end col-->
        </div>
    </div>

    <div id="login-modal" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="text-center mt-2 mb-4">
                        <a href="index.html" class="text-success">
                            <span><img src="assets/images/logo-dark.png" alt="" height="18"></span>
                        </a>
                    </div>

                    <form action="" class="ps-3 pe-3">
                        @csrf
                        <div style="display:none" id="msg-error" class="alert alert-danger" role="alert">
                            <span id="msg-error-text"></span>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Add Tag</label>
                            <input class="form-control" id="name" required="" placeholder="Nike">
                        </div>

                        <div class="mb-3 text-center">
                            <button class="btn rounded-pill btn-primary" onClick="save()" type="button">Save</button>
                        </div>

                    </form>

                </div>
            </div><!-- /.modal-content -->
        </div><!-- /.modal-dialog -->
    </div>

    <!-- Model Danger Header Modal -->
<div id="delete-modal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="danger-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-danger">
                <h4 class="modal-title" id="danger-header-modalLabel">Delete Tag ?</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
            </div>
            <div class="modal-body">
                Would you like to delete tag : <span id="name-tag"></span>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal" onclick="destroy()">Delete</button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
@endsection

@section('script')
    
    <script>

        let tag_id
        let tag_name

        function pDestroy(id,name){
            tag_id = id
            tag_name = name
            $('#name-tag').html(name)
        }

        function save(){

            var name = $('#name').val()
            var token = $('input[name="_token"]').val()


            if(name==''){
                $('#msg-error').fadeIn()
                $('#msg-error-text').html('Field Requird')
            } else{
                $('#name').val("")
                $("#login-modal").modal('toggle')
                $.ajax({
                    url : "{{ route('save-tag') }}",
                    type : 'POST',
                    data : { 'name' : name, '_token':token },
                    success: function(id, status){
                        var newname = "'"+name+"'"
                        $("#table-data>tbody").append('<tr id="tag-'+id+'"><td>'+name+'</td><td style="text-align: right;"><a onclick="pDestroy('+id+','+newname+')" data-bs-toggle="modal" data-bs-target="#delete-modal" href="#"><i class="dripicons-trash"></i></a><a href=""><i class=" dripicons-document-edit"></i></a></td></tr>'),
                        $.NotificationApp.send("created succesfuly","Category has created succesfuly", "bottom-right","#0acf97","success")
                    },
                    error: function(result, status, error){
                        $.NotificationApp.send("Error",error, "bottom-right","#fa5c7c","error")  
                    }
                })
            }
        }

        function destroy(){

            var route = "{{ route('delete-tag',':id') }}"
            route = route.replace(':id',tag_id)

            $.ajax({
                url : route,
                type : 'GET',

                success: function(data, status) {
                    $('#tg-'+tag_id).remove()
                    $.NotificationApp.send("deleted succesfuly","has deleted succesfuly", "bottom-right","#0acf97","success")
                },

                error: function (result, status, error) {
                    $.NotificationApp.send("Error",error, "bottom-right","#fa5c7c","error")      
                }
            })
        }

    </script>
@endsection