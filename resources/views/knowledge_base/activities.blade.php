@extends('layouts.app')

@section('content')
<style>
.timeline-body.comments {
    padding: 0px;
}
.timeline-body {
    width: 100%;
    float: left;
    padding: 10px;
}
.comments {
    float: left;
    width: 100%;
    padding: 0px;
    margin: 0px;
    background: #f9f9f9;
}
.comment-item:first-child {
    border-top: 1px solid #007bff;
}
.comment-item {
    float: left;
    width: 100%;
    padding: 10px 10px 8px;
    line-height: 15px;
    border-bottom: 1px solid #dbedff;
}
.comment-item img {
    width: 30px;
    height: 30px;
    margin: 0px 10px 20px 0px;
    border: 3px solid #FFF;
    -moz-border-radius: 20%;
    -webkit-border-radius: 20%;
    border-radius: 20%;
    float: left;
}
.comment-item p {
    margin-bottom: 0px;
    line-height: 13px;
    margin-bottom: 5px;
    font-size: 11px;
}
.comment-item small {
    line-height: 10px;
}
.text-muted {
    color: #CCD0D9 !important;
}
.liked{
  color:#3d9aec !important;
}
.dropdown {
  position: relative;
  display: inline-block;
}

.dropdown-content {
  display: none;
  position: absolute;
  right:15%;
  background-color: #f1f1f1;
  min-width: 160px;
  box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
  z-index: 1;
  max-height: 300px;
  overflow-y: scroll;
}

.dropdown-content a {
  color: black;
  padding: 12px 16px;
  text-decoration: none;
  display: block;
}

.dropdown-content a:hover {background-color: #ddd;}

.dropdown:hover .dropdown-content {display: block;}

.view_comments{
  font-size: 15px;
  display: block;
  cursor: pointer;
}
</style>
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>All Activities</h1>
          </div>
          <div class="col-sm-6">
           
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          
          <div class="col-md-12">
            <div class="card">
              <div class="card-header p-2">
                <ul class="nav nav-pills">
                  <li class="nav-item"><a class="nav-link active" href="#activity" data-toggle="tab">All posts</a></li>
                  <li class="nav-item"><a class="nav-link" href="#timeline" data-toggle="tab">My posts</a></li>
                  <li class="nav-item"><a class="nav-link" href="#settings" data-toggle="tab">add post</a></li>
                </ul>
              </div><!-- /.card-header -->
              <div class="card-body">
                <div class="tab-content">
                  <div class="active tab-pane" id="activity">
                    <!-- Post -->
                    @foreach($all_posts as $post)
                <div class="post">
                        <div class="user-block">
                        <img class="img-circle img-bordered-sm" src="/admin/dist/img/avatar5.png" alt="user image">
                        <span class="username">
                            <a href="#">{{$post->user->name}}</a>
                            {{-- <a href="#" class="float-right btn-tool"><i class="fas fa-times"></i></a> --}}
                        </span>
                        <span class="description">{{$post->created_at}}</span>
                        </div>
                        <!-- /.user-block -->
                        <p>
                            {{$post->body}}
                        </p>

                        
                        {{-- <a href="#" class="link-black text-sm mr-2"><i class="fas fa-share mr-1"></i> Share</a> --}}
                        @if(in_array($post->id,$likes_array))
                        <a style="cursor: pointer;" data-id="{{$post->id}}" data-likes="{{count($post->likes)}}" class="link-black liked text-sm add_like"><i class="far fa-thumbs-up mr-1"></i> Like </a>
                        @else
                        <a style="cursor: pointer;" data-id="{{$post->id}}" data-likes="{{count($post->likes)}}" class="link-black text-sm add_like"><i class="far fa-thumbs-up mr-1"></i> Like </a>
                        @endif
                        <span class="float-right">
                          <div class="dropdown">
                            <a class="link-black text-sm likes-num dropbtn">
                              <i class="far fa-thumbs-up mr-1"></i> {{count($post->likes)}} &nbsp;
                            </a>
                            <div class="dropdown-content">
                              @foreach($post->likes as $like)
                              <a>{{$like->user->name}}</a>
                              @endforeach
                            </div>
                          </div>
                          <a class="link-black text-sm comments-num">
                            <i class="far fa-comments mr-1"></i> {{count($post->comments)}}
                          </a>
                            
                        </span>
                        @if(count($post->comments)>0)
                        <a class="view_comments">view comments &nbsp;<i class="fa fa-angle-down"></i></a>
                        @endif
                        <div class="timeline-body comments">
                          <div class="comments_to_hide"  style="display:none;">
                            @foreach($post->comments as $comment)
                            <div class="comment-item">
                                <img src="/admin/dist/img/avatar5.png">
                                <h6>{{$comment->user->name}}</h6>
                                <p>{{$comment->comment}}</p>
                                <small class="text-muted">{{$comment->created_at}}</small>
                            </div> 
                            @endforeach
                          </div>
                        </div>
                        <input class="form-control form-control-sm comment-input" data-id="{{$post->id}}" data-comments="{{count($post->comments)}}" type="text" placeholder="Type a comment">
                    </div>
                    <!-- /.post -->
                    @endforeach
                    <!-- /.post -->

                    
                  </div>
                  <!-- /.tab-pane -->
                  <div class="tab-pane" id="timeline">
                <!-- Post -->
                @foreach($my_posts as $post)
                <div class="post">
                        <div class="user-block">
                        <img class="img-circle img-bordered-sm" src="/admin/dist/img/avatar5.png" alt="user image">
                        <span class="username">
                            <a href="#">{{$post->user->name}}</a>
                            {{-- <a href="#" class="float-right btn-tool"><i class="fas fa-times"></i></a> --}}
                        </span>
                        <span class="description">{{$post->created_at}}</span>
                        </div>
                        <!-- /.user-block -->
                        <p class="post-body">
                            {{$post->body}}
                        </p>

                        <p>
                        <button style="width: 8%; display:inline-block;" data-id="{{$post->id}}" type="button" class="btn btn-block btn-outline-info edit-post" >edit</button>
                        <form  action="{{ url('/activities', ['id' => $post->id]) }}" method="post">
                            <button style="width: 8%; display:inline-block; margin-top: 0px;" type="submit" class="btn btn-block btn-outline-danger">delete</button>
                            @method('delete')
                            @csrf
                        </form>
                      </p>
                    </div>
                    <!-- /.post -->
                    @endforeach
                  </div>

                  <div class="tab-pane" id="settings">
                    <form class="form-horizontal" method="post" action="{{route('activities.store')}}">
                        @csrf
                      <div class="form-group row">
                        <label for="inputExperience" class="col-sm-2 col-form-label">Your post</label>
                        <div class="col-sm-10">
                          <textarea class="form-control" id="inputExperience" name="body" placeholder=""></textarea>
                        </div>
                      </div>
                      <div class="form-group row">
                        <div class="offset-sm-2 col-sm-10">
                          <button type="submit" class="btn btn-danger">Submit</button>
                        </div>
                      </div>
                    </form>
                  </div>
                  <!-- /.tab-pane -->
                </div>
                <!-- /.tab-content -->
              </div><!-- /.card-body -->
            </div>
            <!-- /.nav-tabs-custom -->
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
              <h4 class="modal-title">Edit post</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
                <form class="form-horizontal" id="edit_post" method="post" action="">
                    @csrf
                    @method('put')
                  <div class="form-group row">
                    <label for="inputExperience" class="col-sm-2 col-form-label">Your post</label>
                    <div class="col-sm-10">
                      <textarea class="form-control edit_post_input" id="inputExperience" name="body" placeholder=""></textarea>
                    </div>
                  </div>
                  <div class="form-group row">
                    <div class="offset-sm-2 col-sm-10">
                      <button type="submit" class="btn btn-danger">Submit</button>
                    </div>
                  </div>
                </form>
            </div>
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
              {{-- <button type="button" class="btn btn-primary">Save changes</button> --}}
            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal -->
{{-- @push('page_scripts') --}}
<script src="/js/jquery-3.5.1.min.js"></script>
<script>
$('.comment-input').keypress(function (e) {
  if (e.which == 13) {
    var input = $(this);
    var comment = $(this).val();
    var post_id =$(this).data("id");
    var comments_num = $(this).data("comments");
    var comments_count = $(this).siblings('.float-right').children('.comments-num');
    $.ajax({
        url: '/add_comment',
        type: 'post',
        data: {
            "_token": "{{ csrf_token() }}",
            "comment" : comment,
            "post_id" : post_id,

        },
        success: function(data){
          input.siblings('.comments').append('<div class="comment-item">'+
                              '<img src="/admin/dist/img/avatar5.png">'+
                              '<h6>{{ auth()->user()->name }}</h6>'+
                              '<p>'+data.comment+'</p>'+
                              '<small class="text-muted">'+data.created_at+'</small>'+
                          '</div> ');
            var comment =input.val('');
            comments_num = comments_num+1;
            comments_count.html('<i class="far fa-comments mr-1"></i> '+comments_num);
        },
        error: function(error){
            console.log(error);
        }
    });    //<---- Add this line
  }
});
</script>
<script>
$(document).on('click','.add_like',function (e) {
    var like_link = $(this);
    var users = $(this).siblings('.float-right').children('.dropdown').children('.dropdown-content');
    var likes_num = $(this).siblings('.float-right').children('.dropdown').children('.likes-num');
    var post_id =$(this).data("id");
    if($(like_link).hasClass('liked')){
      $.ajax({
        url: '/remove_like',
        type: 'DELETE',
        data: {
            '_method': 'DELETE',
            "_token": "{{ csrf_token() }}",
            "post_id" : post_id,
            

        },
        success: function(data){
            like_link.css('color','#6c757d');
            like_link.removeClass('liked');
            var item = "";
            var count=0;
            $(data).each(function (i, f) {
                item += '<a>'+f.user.name+'</a>';
                count++;
            });
            users.html();
            users.html(item);
            likes_num.html('<i class="far fa-thumbs-up mr-1"></i> '+count + " &nbsp;");
        },
        error: function(error){
            console.log(error);
        }
      });
    }else{
      $.ajax({
        url: '/add_like',
        type: 'post',
        data: {
            "_token": "{{ csrf_token() }}",
            "post_id" : post_id,

        },
        success: function(data){
            like_link.css('color','#3d9aec');
            like_link.addClass('liked');
            var item = "";
            var count=0;
            $(data).each(function (i, f) {
                item += '<a>'+f.user.name+'</a>';
                count++;
            });
            users.html();
            users.html(item);
            likes_num.html('<i class="far fa-thumbs-up mr-1"></i> '+count + " &nbsp;");
        },
        error: function(error){
            console.log(error);
        }
      });
    }
    
});
</script>
<script>
$(document).on('click','.edit-post',function(){
  alert('test');
  var post = $(this).parent().siblings('.post-body').html();
  var post_id = $(this).data('id');
  $('#edit_post').attr('action', '/activities/'+post_id);
  $('.edit_post_input').html(post);

  $('#modal-default').modal('show');

});
</script>
<script>
$(document).on('click','.view_comments',function(){
  var toggle = $(this).siblings('.comments').children('.comments_to_hide').toggle();
  if(toggle.is(":visible")){
    $(this).html('hide comments &nbsp;<i class="fa fa-angle-up"></i>');
  }else{
    $(this).html('view comments &nbsp;<i class="fa fa-angle-down"></i>');
  }
});
</script>
 {{-- @endpush  --}}
@endsection
