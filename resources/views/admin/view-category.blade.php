@extends('admin.AdminLayout.master-layout')
@section('admin-content')
<div class="main-panel">
  <div class="content-wrapper">
    <div class="row">
      <div class="col-md-12">
        <div class="card">
          @session('success')
              <div class="alert alert-success alert-dismissible fade show" role="alert">
                  {{$value}}
                  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                  </button>
              </div>
          @endsession
          <div class="table-responsive pt-3">
            <table class="table table-striped project-orders-table">
              <thead>
                <tr>
                  <th class="ml-5">ID</th>
                  <th>Thumbnail</th>
                  <th>Image</th>
                  <th>Category Name</th>
                  <th>Setup Count</th>
                  <th>Description</th>
                  <th>Created At</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($record as $item)
                  <tr>
                    <td>{{$item->id}}</td>
                    <td><img src="{{asset('storage/'.$item->thumbnail)}}" alt=""></td>
                    <td><img src="{{asset('storage/'.$item->image)}}" alt=""></td>
                    <td>{{$item->category_name}}</td>
                    <td>{{$item->setup_count}}</td>
                    <td>{{$item->description}}</td>
                    <td>{{$item->created_at}}</td>
                    <td>
                      <div class="d-flex align-items-center">
                        <a type="button" href="{{route('updateCategory',$item->id)}}" class="btn btn-success btn-sm btn-icon-text mr-3">
                          Edit
                          <i class="typcn typcn-edit btn-icon-append"></i>                          
                        </a>
                        <a type="button" href="{{route('deleteCategory',$item->id)}}" class="btn btn-danger btn-sm btn-icon-text">
                          Delete
                          <i class="typcn typcn-delete-outline btn-icon-append"></i>                          
                        </a>
                      </div>
                    </td>
                  </tr> 
                @empty
                    <p class="text-center">No Record Found</p>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
        
