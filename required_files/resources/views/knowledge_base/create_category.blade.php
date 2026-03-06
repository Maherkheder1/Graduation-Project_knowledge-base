@extends('layouts.app')

@section('content')

  
      <!-- Main content -->
      <section class="content">

<div class="card card-primary">
        <div class="card-header">
          <h3 class="card-title">Create category</h3>
        </div>
        <!-- /.card-header -->
        <!-- form start -->
        <form method="post" action="/wikis/categories/store" role="form">
          @csrf
          <div class="card-body">
            <div class="form-group">
              <label for="exampleInputEmail1">name</label>
              <input type="text" class="form-control" id="exampleInputEmail1" name="category_name" required>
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