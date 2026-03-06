@extends('layouts.app')

@section('content')

  
      <!-- Main content -->
      <section class="content">

<div class="card card-primary">
        <div class="card-header">
          <h3 class="card-title">Create article</h3>
        </div>
        <!-- /.card-header -->
        <!-- form start -->
        <form method="post" action="{{route('wikis.store')}}" role="form" enctype="multipart/form-data">
          @csrf
          <div class="card-body">
            <div class="form-group">
              <label for="exampleInputEmail1">Title</label>
              <input type="text" class="form-control" id="exampleInputEmail1" name="title" required>
            </div>
            <div class="form-group">
              <label for="exampleInputPassword1">category</label>
              <select name="category_id" class="form-control" required>
                  @foreach($cats as $cat)
                    <option value="{{$cat->id}}">{{$cat->category_name}}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
              <label for="exampleInputFile">Attached files</label>
              
                  <input type="file" multiple class="form-control" name="attached_files[]">
                  {{-- <label class="custom-file-label" for="exampleInputFile">Choose file</label> --}}
               
            </div>
            <div class="form-group">
                <label for="exampleInputPassword1">Text</label>
                <div class="mb-3">
                    <textarea class="textarea" placeholder="Place text here" name="article" required
                            style="width: 100%; height: 200px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;"></textarea>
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
@endpush
@endsection