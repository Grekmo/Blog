@extends('layouts.admin-master')

@section('content')
    <div class="container-fluid">

        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Home</a></li>
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Posts</a></li>
                            <li class="breadcrumb-item active">Liste Posts</li>
                        </ol>
                    </div>
                    <h4 class="page-title">Posts</h4>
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
                                <a href="{{ url('admin/add-post') }}" class="btn btn-danger mb-2"><i class="mdi mdi-plus-circle me-2"></i> {{ __('Add Post') }} </a>
                            </div>
                            <div class="col-sm-8">
                                <div class="text-sm-end">
                                    <button type="button" class="btn btn-success mb-2 me-1"><i class="mdi mdi-cog-outline"></i></button>
                                    <button type="button" class="btn btn-light mb-2 me-1">Import</button>
                                    <button type="button" class="btn btn-light mb-2">Export</button>
                                </div>
                            </div><!-- end col-->
                        </div>
                        <h4 class="header-title">Posts</h4>

                        <table class="table table-centered mb-0">
                            <thead>
                                <tr>
                                    <th>Image</th>
                                    <th>Category</th>
                                    <th>Title</th>
                                    <th>Content</th>
                                    <th>Tags</th>
                                    <th>Status</th>
                                    <th>action</th>
                                </tr>
                            </thead>
                            <tbody>

                       
                
                            @foreach ($posts as $post)
                
                            <tr id="post-{{ $post->id  }}">
                                <td> <img src="{{ url('uploads/'.$post->image)}}" alt="" width="60"></td>
                                <td> {{ $post->category->name  }}</td>
                                <td> {{ $post->title  }}</td>
                                <td> {{ $post->content  }}</td>
                                <td>    

                                    @foreach ($post->tag as $tag)
                                        <span class="badge bg-primary"> {{ $tag->name }} </span>
                                        <br>
                                    @endforeach

                                </td>
                                <td>
                                    @if ($post->status == 1)
                                        <span class="badge bg-success">Visible</span>
                                    @else 
                                        <span class="badge bg-danger">Hidden</span>
                                    @endif
                
                                </td>
                                <td style="text-align: right;"> 
                                    <a onClick="pDestroy({{$post->id}},'{{$post->title}}')" data-bs-toggle="modal" data-bs-target="#delete-modal" href="#">
                                        <i class="dripicons-trash"></i>
                                    </a> 
                                    <a href="{{ url('admin/edit-post/'.$post->id ) }}"><i class=" dripicons-document-edit"></i></a> 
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
     <!-- Model Danger Header Modal -->
<div id="delete-modal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="danger-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-danger">
                <h4 class="modal-title" id="danger-header-modalLabel">Delete Post ?</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
            </div>
            <div class="modal-body">
                Would you like to delete this Post : <span id="title-post"></span>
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
        let post_id
        let post_title
        
        function pDestroy(id,title) {

          

            post_id = id
            post_title = title
            console.log(title)
            $('#title-post').html(title)
        }

        function destroy() {
            
            var route = "{{ route('delete-post',':id')}}"
            route = route.replace(':id',post_id)

            $.ajax({
                url : route,
                type : 'GET',
                success:function(data, status){
                    $('#post-'+post_id).remove()
                    $.NotificationApp.send("deleted succesfully","has been deleted succesfuly","bottom-right","#0acf97","success")
                },
                error:function(result,status,error){
                    $.NotificationApp.send("Error",error,"bottom-right","#fa5c7c","error")
                }
            })
        }

    </script>
@endsection
