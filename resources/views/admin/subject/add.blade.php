@extends('layouts.app')
@section('content')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Add New subject</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Add New Subject</li>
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
                <h3 class="card-title">Add subject</h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              
              <form  method="post">
              {{csrf_field()}}
                <div class="card-body">
                    
                  <div class="form-group">
                    <label>Subject Name :</label>
                    <input type="text" class="form-control" placeholder="Enter name" name="name" required>
                  </div>
                  
                  <div class="form-group">
                    <label>Subject Type :</label>
                    <input type="text" class="form-control" placeholder="Enter type" name="type" required>
                  </div>

                  <div class="form-group">
                    <label>Status :</label>
                    <select  class="form-control" name="status" require>
                        <option disabled>--Select--</option>
                        <option value="0">Active</option>
                        <option value="1">Inactive</option>
                    </select>
                    
                  </div>
                 
                  <div class="card-footer">
                  <button type="submit" class="btn btn-primary btn-block">Submit</button>
                </div>
                <a href="{{ url('admin/subject/list')}}" class="btn"><u>Back</u></a>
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
