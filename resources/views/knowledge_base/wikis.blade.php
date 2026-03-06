@extends('layouts.app')

@section('content')
<style>
a{
    text-decoration: none;
    color:black;
    cursor: pointer;
}

.tag{
    display: inline-block;
    padding: 7px;
    background-color: #d0d0d0;
    border-radius: 9%;
    font-size: 13px;
}

.btn-secondary{
  display: inline-block;
  width: 30%;
  margin-top:0px !important;
}

.fa-plus{
  font-size: 12px;
}
</style>
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Wikis</h1>
          </div>
          <div class="col-sm-6">
              <button onclick="window.location.href='/wiki_categories'" type="button" class="btn btn-info"><i class="fa fa-eye" aria-hidden="true"></i> categories</i></button>
                <button onclick="window.location.href='wikis/categories/create'" type="button" class="btn btn-success"><i class="fas fa-plus"></i> new category</button>
                <button onclick="window.location.href='/my_wikis'" type="button" class="btn btn-info"><i class="fa fa-eye" aria-hidden="true"></i> my wikis</i></button>
                <button onclick="window.location.href='/wikis/create'" type="button" class="btn btn-success"><i class="fa fa-plus"></i> new wiki</button>

          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
            <div class="col-md-3">
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title">Categories</h3>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body">
                        @foreach($cats as $cat)
                        <i style="font-size: 12px; color:{{$cat->color}}" class="fa fa-circle" aria-hidden="true"></i> <a data-id="{{$cat->id}}" data-name="{{$cat->category_name}}" class="wiki_cat">{{$cat->category_name}}</a><br><hr>
                        @endforeach
                    </div>
                    <!-- /.card-body -->
                </div>
            </div>
          <div class="col-md-9">
            <div class="card">
                <div class="card-body">
                        <table id="example2" class="table table-bordered table-hover">
                                <thead>
                                <tr>
                                  <th class="type">All wikis</th>
                                </tr>
                                </thead>
                                <tbody class="wikis_table">
                                @foreach($wikis as $wiki)
                                <tr>
                                  <td>
                                      <a href="/wikis/{{$wiki->id}}">{{$wiki->title}}<br>
                                        <p class="tag" style="background-color: {{$wiki->category->color}};">{{$wiki->category->category_name}}</p>
                                    </a>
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
      "paging": false,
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
$(document).on('click','.wiki_cat',function (e) {
    var link = $(this);
    var cat_id =$(this).data("id");
    var cat_name =$(this).data("name");
    
      $.ajax({
        url: '/view_wiki_category/'+cat_id,
        type: 'GET',
        data: {
        },
        success: function(data){
            var item = "";
            $(data).each(function (i, f) {
                item +=
                '<tr>'+
                '<td>'+
                '<a href="/wikis/'+f.id+'">'+f.title+'<br>'+
                '<p class="tag" style="background-color: '+f.category.color+';">'+f.category.category_name+'</p>'+
                '</a></td>'+
                '</tr>';
            });
            $(".type").html(cat_name);
            $(".wikis_table").html();
            $(".wikis_table").html(item);

        },
        error: function(error){
            console.log(error);
        }
      });
    
});
</script>
@endpush
@endsection
