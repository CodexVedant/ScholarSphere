@extends('layouts.app')
@section('content')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Edit Admin</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Edit Admin</li>
            </ol>
          </div>
          
        </div>
      </div><!-- /.container-fluid -->
    </section>
    <section class="content">
        <div class="container-fluid">
            <div class="row">
              <!-- left column -->
             <div class="col-md-6">
                <!-- general form elements -->
             <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title">Edit Admin</h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              
              <form  method="post">@include('message')
              {{csrf_field()}}
                <div class="card-body">
                  <div class="form-group">
                    <label>Name :</label>
                    <input type="text" class="form-control" value="{{ $getRecord->name}}" placeholder="Enter name" name="name" required>
                  </div>
                  <div class="form-group">
                      <label for="email">Email:</label>
                      <input type="email" class="form-control" id="email" name="email" required
                          value="{{ old('email', $getRecord->email) }}">  @if ($errors->has('email'))
                          <ul class="text-danger">
                              @foreach ($errors->get('email') as $error)
                                  <li>{{ $error }}</li>
                              @endforeach
                          </ul>
                      @endif
                  </div>

                  <div class="form-group">
                    <label >Password :</label>
                    <input type="text" class="form-control"  placeholder="Password" name="password" >
                  </div>
                  <div class="card-footer">
                  <button type="submit" class="btn btn-primary btn-block">Submit</button>
                </div><a href="{{ url('admin/admin/list')}}" class="btn"><u>Back</u></a>
              </form>
                </div>
                <!-- /.card-body -->
             </div>
                <!-- /.card -->
            </div>
            <!-- /.row -->
        </div><!-- /.container-fluid -->
    </section>
</div>
<!-- ./wrapper -->
@endsection
