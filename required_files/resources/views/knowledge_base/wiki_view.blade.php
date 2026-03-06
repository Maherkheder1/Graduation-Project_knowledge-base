@extends('layouts.app')

@section('content')

<section class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
             
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
              </ol>
            </div>
          </div>
        </div><!-- /.container-fluid -->
      </section>
  
      <!-- Main content -->
      <section class="content">
  
        <!-- Default box -->
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">{{$wiki->title}}</h3>
  
          </div>
          <div class="card-body">
            <div class="row">
              <div class="col-12 col-md-12 col-lg-8 order-2 order-md-1">
                <div class="row">
                  <div class="col-12">
                        {!! $wiki->article !!}
                  </div>
                </div>
              </div>
              <div class="col-12 col-md-12 col-lg-4 order-1 order-md-2">
                
                <div class="text-muted">
                  <p class="text-sm">Created by:
                    <b class="d-block">{{$wiki->user->name}}</b>
                  </p>
                  <p class="text-sm">Created at:
                    <b class="d-block">{{$wiki->created_at}}</b>
                  </p>
                </div>
                @if(count($wiki->files)>0)
                <h5 class="mt-5 text-muted">attached files</h5>
                <ul class="list-unstyled">
                  @foreach($wiki->files as $file)
                  <li>
                    <a href="/files/wikis/{{$file->file_name}}" target="_blank" class="btn-link text-secondary"><i class="far fa-fw fa-file-pdf"></i>{{$file->file_name}}</a>
                  </li>
                  @endforeach
                  
                </ul>
                @endif
              </div>
            </div>
          </div>
          <!-- /.card-body -->
        </div>
        <!-- /.card -->
  
      </section>
      <!-- /.content -->
@endsection