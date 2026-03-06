@extends('layouts.app')

@section('content')

  
      <!-- Main content -->
      <section class="content">

<div class="card card-primary">
        <div class="card-header">
          <h3 class="card-title">Edit article</h3>
        </div>
        <!-- /.card-header -->
        <!-- form start -->
        <form method="post" action="{{route('wikis.update',$wiki->id)}}" role="form" enctype="multipart/form-data">
          @csrf
          @method('put')
          <div class="card-body">
            <div class="form-group">
              <label for="exampleInputEmail1">Title</label>
              <input type="text" class="form-control" value="{{$wiki->title}}" id="exampleInputEmail1" name="title" required>
            </div>
            <div class="form-group">
              <label for="exampleInputPassword1">category</label>
              <select name="category_id" class="form-control" required>
                  @foreach($categories as $cat)
                    <option @if($cat->id == $wiki->category_id) selected @endif value="{{$cat->id}}">{{$cat->category_name}}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
              <label for="exampleInputFile">Attached files</label>
              
                  <input type="file" multiple class="form-control" name="attached_files[]">
                  {{-- <label class="custom-file-label" for="exampleInputFile">Choose file</label> --}}
               
            </div>

            @if(count($wiki->files)>0)
                <h5 class="mt-5 text-muted">attached files</h5>
                <ul class="list-unstyled">
                  @foreach($wiki->files as $file)
                  <li>
                    <a href="/files/wikis/{{$file->file_name}}" target="_blank" class="btn-link text-secondary"><i class="far fa-fw fa-file-pdf"></i>{{$file->file_name}}</a> 
                    <button data-id="{{$file->id}}" style="margin-left: 1%;" type="button" class="btn btn-outline-danger btn-xs deleteA" data-token="{{csrf_token()}}"><i class="fas fa-times"></i></button>
                  </li>
                  @endforeach
                  
                </ul>
            @endif

            <div class="form-group">
                <label for="exampleInputPassword1">Text</label>
                <div class="mb-3">
                    <textarea class="textarea" placeholder="Place text here" name="article" required
                            style="width: 100%; height: 200px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;">{{$wiki->article}}</textarea>
                </div>
                
                </div>
          </div>
          <!-- /.card-body -->

          <div class="card-footer">
            <button type="submit" class="btn btn-primary">Submit</button>
          </div>
        </form>
      </div>

    </section>
    <!-- /.content -->
@push('page_scripts')
    <script>
        $(function () {
            // Summernote
            $('.textarea').summernote()
        })
    </script>
    <script>
        $(document).on('click','.deleteA',function(e){
            var id = $(this).data('id');
            var token = $(this).data('token');
            var element = $(e.currentTarget);
            var tr = element.closest('li');

            $.ajax({
                url: '/wikis/delete_attached_file/'+id,
                type: 'DELETE',
                data: {
                    'id':id,
                    '_method': 'DELETE',
                    '_token': token,
                },
                success: function(data){
                    tr.fadeOut('slow');
                    // tr.remove/();
                },
                error: function(error){
                    toastr.error('error!');  
                }
            });

        });
    </script>
@endpush
@endsection