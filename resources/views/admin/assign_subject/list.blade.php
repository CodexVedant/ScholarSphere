@extends('layouts.app')
@section('content')
<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-12 d-flex justify-content-between align-items-center">
          <h1>Assign Subject List</h1>
          <a href="{{ url('admin/assign_subject/add')}}" class="btn btn-primary float-sm-right">Assign Subject</a>
        </div>
      </div>
    </div></section>

  <section class="content-header">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-12">
        <div class="card ">
          <div class="card-header ">
            <h4> <b> Search Assigned Subject</b></h4>
          </div>
          <form method="get">
          <div class="card-body">
              <div class="row">
                <div class="form-group col-md-3">
                  <label>Class Name :</label>
                  <input type="text" class="form-control" value="{{Request::get('class_name')}}" placeholder="Enter name" name="class_name">
                </div>
                <div class="form-group col-md-3">
                  <label>Subject Name :</label>
                  <input type="text" class="form-control" value="{{Request::get('subject_name')}}" placeholder="Enter name" name="subject_name">
                </div>
                <div class=" form-group col-md-1">
                  <button type="submit" class="btn btn-primary btn-block" style="margin-top:30px;">Search</button>
                </div>
                <div class=" form-group col-md-1">
                  <a href="{{url('admin/assign_subject/list')}}" class="btn btn-success btn-block" style="margin-top:30px;">Reset</a>
                </div>
              </div>
            </div>
          </form>
          </div>
        </div>
      </div></div>@include('message')
  {{csrf_field()}}

  
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-12">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title"> <b>Assigned Subject List</b></h3>
            </div>
            <div class="card-body p-0">
              <table class="table table-striped">
                <thead>
                  <tr>
                    <th>Id :</th>
                    <th>Class Name :</th>
                    <th>Subject Name :</th>
                    <th>Status :</th>
                    <th>Created By :</th>
                    <th>Created Date :</th>
                    <th>Actions :</th>
                  </tr>
                </thead>
                <tbody>@foreach($getRecord as $value)
                  <tr>
                    <td>{{ $value->id }}</td>
                    <td>{{ $value->class_name }}</td>
                    <td>{{ $value->subject_name }}</td>
                    <td>
                      @if($value->status==0)
                       Active
                      @else
                      Inactive
                      @endif
                    </td>
                    <td>{{ $value->created_by_name}}</td>
                    <td>{{ date('D-m-y H:i A',strtoTIme($value->created_at)) }}</td>
                    <td>
                    <a href="{{ url('admin/assign_subject/edit/'.$value->id)}}" class="btn btn-primary">Edit</a>
                    <a href="{{ url('admin/assign_subject/delete/'.$value->id)}}" class="btn btn-danger">Delete</a>
                    </td>
                  </tr>
                  @endforeach</tbody>
              </table>
              <div class=" mt-3 " style="margin-left: 40%;">
              {!! $getRecord->appends(Illuminate\Support\Facades\Request::except('page'))->links() !!}
            </div>

            </div>
            </div>
          </div>
      </div>
    </div></div>
@endsection

