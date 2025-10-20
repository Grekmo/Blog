@extends('layouts.admin-master')

@section('content')
    <div class="container-fluid">

        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Home</a></li>
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Categories</a></li>
                            <li class="breadcrumb-item active">Liste categories</li>
                        </ol>
                    </div>
                    <h4 class="page-title">Categories</h4>
                </div>
            </div>
        </div>

        @if(session('message'))
            <div class="alert alert-success"> {{ session('message') }} </div>
        @endif
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row mb-2">
                            <div class="col-sm-4">
                                <a href="" data-bs-toggle="modal" data-bs-target="#login-modal" class="btn btn-danger mb-2"><i class="mdi mdi-plus-circle me-2"></i> {{ __('Add Category') }} </a>
                                
                            
                            </div>
                            <div class="col-sm-8">
                                <div class="text-sm-end">
                                    <button type="button" class="btn btn-success mb-2 me-1"><i class="mdi mdi-cog-outline"></i></button>
                                    <button type="button" class="btn btn-light mb-2 me-1">Import</button>
                                    <button type="button" onclick="test('hhhhh',55)" class="btn btn-light mb-2">Export</button>
                                </div>
                            </div><!-- end col-->
                        </div>
                        <h4 class="header-title">Categories</h4>

                        <table class="table table-centered mb-0" id="table-data">
                            <thead>
                                <tr>
                                    <th>name</th>
                                    <th style="text-align: right;">action</th>
                                </tr>
                            </thead>
                            <tbody>

                       
                                
                            @foreach ($categories as $category)
                
                            <tr id="cat-{{ $category->id  }}">
                                <td> {{ $category->name  }}</td>
                                <td style="text-align: right;"> 
                                    <a onClick="pDestroy({{$category->id}},'{{$category->name}}')" data-bs-toggle="modal" data-bs-target="#delete-modal" href="#">
                                        <i class="dripicons-trash"></i>
                                    </a> 
                                    <a href="{{ url('admin/edit-category/'.$category->id ) }}"><i class=" dripicons-document-edit"></i></a> 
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
                            <label class="form-label">Add Category</label>
                            <input class="form-control" id="name" required="" placeholder="Sport">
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
                <h4 class="modal-title" id="danger-header-modalLabel">Delete Category ?</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
            </div>
            <div class="modal-body">
                Would you like to delete category : <span id="name-category"></span>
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

       
        let category_id
        let category_name

        function pDestroy(id,name){

            category_id = id
            category_name = name
            $('#name-category').html(name)
        }

        function save(){

            var name = $('#name').val()
            var token = $('input[name="_token"]').val()
          

            if(name==""){
                $('#msg-error').fadeIn()
                $('#msg-error-text').html('Field Required')
            } else {
                $('#name').val("")
                $("#login-modal").modal('toggle')
                $.ajax({
                    url: "{{ route('save-category') }}",
                    type : 'POST',
                    data: { 'name' : name, '_token':token },
                    success: function(id, status) {
                        var newname = "'"+name+"'"
                        $("#table-data>tbody").append('<tr id="cat-'+id+'"><td> '+name+'</td><td style="text-align: right;"><a onclick="pDestroy('+id+','+newname+')" data-bs-toggle="modal" data-bs-target="#delete-modal" href="#"><i class="dripicons-trash"></i></a><a href=""><i class=" dripicons-document-edit"></i></a></td></tr>')
                        $.NotificationApp.send("created succesfuly","Category has created succesfuly", "bottom-right","#0acf97","success")
                    },
                    error: function(result, status, error){
                        $.NotificationApp.send("Error",error, "bottom-right","#fa5c7c","error")
                    }

                })
        
            }
        }



        function destroy(){

            var route = "{{ route('delete-category',':id') }}"
            route = route.replace(':id',category_id)
            
            $.ajax({
                url: route,
                type : 'GET',
                
                success: function(data, status) {
                    $('#cat-'+category_id).remove()
                    $.NotificationApp.send("deleted succesfuly","has deleted succesfuly", "bottom-right","#0acf97","success")
                },
                error: function(result, status, error){
                    $.NotificationApp.send("Error",error, "bottom-right","#fa5c7c","error")
                }
                
            })
        }
        
        /*function test(str,id) {

            console.log("Hello string is : "+ str +" . and id : "+id);
        }*/
        
    </script>
@endsection