@extends('layouts.app')
@section('content')
<!-- content part -->
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-12 d-flex justify-content-between align-items-center">
            <h1>Admin List</h1>
            <a href="{{ url('admin/admin/add')}}" class="btn btn-primary float-sm-right">Add New Admin</a>
          </div>
        </div>
      </div>
<!-- /.container-fluid -->
    </section>


        <div class="container-fluid">
            <div class="row">
              <!-- left column -->
             <div class="col-md-12">
                <!-- general form elements -->
             <div class="card ">
             <div class="card-header ">
            <h4> <b> Search Admin</b></h4>
          </div>
              <!-- /.card-header -->
              <!-- form start -->
              
              <form  method="get">
               
                <div class="card-body">
                <div class="row">
                  <div class="form-group col-md-3">
                    <label>Name :</label>
                    <input type="text" class="form-control" value="{{Request::get('name')}}" placeholder="Enter name" name="name">
                  </div>
                  <div class="form-group col-md-3">
                    <label for="email">Email :</label>
                      <input type="text" class="form-control" value="{{Request::get('email')}}" placeholder="Enter email" name="email">
                  </div>
                  <div class=" form-group col-md-1">
                  <button type="submit" class="btn btn-primary btn-block" style="margin-top:30px;">Search</button>
                  </div>
                  <div class=" form-group col-md-1">
                  <a href="{{url('admin/admin/list')}}" class="btn btn-success btn-block" style="margin-top:30px;">Reset</a>
                  </div>

                  </div>
                  </div>
              </form>
                </div>
                <!-- /.card-body -->
             </div>
                <!-- /.card -->
            </div>
            <!-- /.row -->
        </div><!-- /.container-fluid -->
    
    
    @include('message')
    {{csrf_field()}}

    <section class="content-header">
        <div class="container-fluid">
          <div class="row">
             <div class="col-md-12">
         <div class="card">
          <div class="card-header">
            <h3 class="card-title"> <b>Admin List</b> | (Total : {{ $getRecord->total()}})</h3>
          </div>              <!-- /.card-header -->
          <div class="card-body p-0">
            <table class="table table-striped">
              <thead>
                <tr>
                  <th>Id :</th>
                  <th>Name :</th>
                  <th>Email :</th>
                  <th>Created Date :</th>
                  <th>Actions :</th>
                </tr>
              </thead>
              <tbody>
                @foreach($getRecord as $value)
                  <tr>
                    <td>{{$value->id}}</td>
                    <td>{{$value->name}}</td>
                    <td>{{$value->email}}</td>
                    <td>{{$value->created_at}}</td>

                    <td>
                    <a href="{{ url('admin/admin/edit/'.$value->id)}}" class="btn btn-primary">Edit</a>
                    <a href="{{ url('admin/admin/delete/'.$value->id)}}" class="btn btn-danger">Delete</a>
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
            <div class=" mt-3 " style="margin-left: 40%;">
              {!! $getRecord->appends(Illuminate\Support\Facades\Request::except('page'))->links() !!}
            </div>

              
          </div>
          <!-- /.card-body -->
        </div>
        <!-- /.card -->
      </div>
      <!-- /.col -->
      </div>
      <!-- /.row -->
      </div><!-- /.container-fluid -->
      </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
      <section class="content-header">
  </section>
    <!-- /.content -->
</div>
  <!-- /.content-wrapper -->
<!-- ./content part -->
@endsection
