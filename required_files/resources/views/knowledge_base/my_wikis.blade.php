@extends('layouts.app')

@section('content')
<style>
    .fa-edit{
        font-size: 13px;
    }
    
    .fa-trash{
        font-size: 13px;
    }
  </style>
   
    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                        <table id="example2" class="table table-bordered table-hover">
                            <thead>
                            <tr>
                                <th class="type">title</th>
                                <th class="type">category</th>
                                <th class="type">actions</th>

                            </tr>
                            </thead>
                            <tbody class="wikis_table">
                            @foreach($wikis as $wiki)
                            <tr>
                                <td>{{$wiki->title}}</td>
                                <td>{{$wiki->category->category_name}}</td>
                                <td>
                                    <button onclick="window.location.href='/wikis/{{$wiki->id}}/edit'" type="button" class="btn btn-primary"><i class="fas fa-edit"></i> Edit</button>
                                    <button data-id="{{$wiki->id}}" data-token="{{csrf_token()}}" type="button" class="btn btn-danger deleteA"><i class="fa fa-trash" aria-hidden="true"></i> delete</button>
                                </td>
                                
                            </tr>
                            @endforeach
                            </table>
                </div>
            </div>
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
    
@push('page_scripts')
<script>
$(function () {
    $('#example2').DataTable({
      "paging": true,
      "lengthChange": false,
      "searching": true,
      "ordering": true,
      "info": false,
      "autoWidth": false,
      "responsive": true,
      "language": {
      "emptyTable": "No articles found"
    }
    });
  });
</script>
<script>
    $(document).on('click','.deleteA',function(e){
        var id = $(this).data('id');
        var token = $(this).data('token');
        var element = $(e.currentTarget);
        var tr = element.closest('tr');

        $.ajax({
            url: '/wikis/'+id,
            type: 'DELETE',
            data: {
                'id':id,
                '_method': 'DELETE',
                '_token': token,
            },
            success: function(data){
                tr.fadeOut('slow');
            },
            error: function(error){
                toastr.error('error!');  
            }
        });

    });
</script>
@endpush
@endsection
