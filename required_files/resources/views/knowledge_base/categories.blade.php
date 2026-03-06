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
                                <th class="type">category</th>
                                <th class="type">actions</th>

                            </tr>
                            </thead>
                            <tbody class="wikis_table">
                            @foreach($cats as $cat)
                            <tr>
                                <td>{{$cat->category_name}}</td>
                                <td>
                                    <button onclick="window.location.href='/wiki_categories/{{$cat->id}}/edit'" type="button" class="btn btn-primary"><i class="fas fa-edit"></i> Edit</button>
                                    <button data-id="{{$cat->id}}" data-token="{{csrf_token()}}" type="button" class="btn btn-danger deleteA"><i class="fa fa-trash" aria-hidden="true"></i> delete</button>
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


<div class="modal fade" id="modal-default">
    <div class="modal-dialog">
        <div class="modal-content">
        <div class="modal-header">
            <h4 class="modal-title">Delete Category</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">
            <p>All wikis in this category will be deleted, delete anyway?</p>
        </div>
        <div class="modal-footer justify-content-between">
            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            <button type="button" class="btn btn-danger delete_cat">Delete</button>
        </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
    <!-- /.modal --> 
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
        $('#modal-default').modal('show');
        var id = $(this).data('id');
        var token = $(this).data('token');
        var element = $(e.currentTarget);
        var tr = element.closest('tr');
        $(document).on('click','.delete_cat',function(e){
        $.ajax({
            url: '/wiki_categories/'+id,
            type: 'DELETE',
            data: {
                'id':id,
                '_method': 'DELETE',
                '_token': token,
            },
            success: function(data){
                $('#modal-default').modal('hide');
                tr.fadeOut('slow');
            },
            error: function(error){
                toastr.error('error!');  
            }
        });
    });


    });
</script>
@endpush
@endsection
