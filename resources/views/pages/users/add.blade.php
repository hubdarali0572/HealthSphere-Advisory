@extends('layout.master')
@push('plugin-styles')
    <link href="{{ asset('assets/plugins/select2/select2.min.css') }}" rel="stylesheet" />
@endpush

@section('content')
    @include('includes.messages')

     <nav class="page-breadcrumb mb-4">
        <h4 class="fw-bold"><i class="fas fa-plus-circle me-2 text-primary"></i>Add The User</h4>
    </nav>
    <div class="row">
        <div class="col-md-12 grid-margin">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('users.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-12 col-md-6 col-lg-6  mb-3">
                                <label for="name" class="form-label">Name <span style="color:red;">*</span></label>
                                <input id="name" class="form-control border border-secondary" name="name" value="{{old('name')}}" type="text"
                                    placeholder="Please Enter the Name">
                            </div>
                            <div class="col-12 col-md-6 col-lg-6  mb-3">
                                <label for="email" class="form-label">Email <span style="color:red;">*</span></label>
                                <input type="email" name="email" id="email" class="form-control border border-secondary" value="{{old('email')}}"
                                    placeholder="Please Enter the Email">
                            </div>
                            <div class="col-12 col-md-6 col-lg-6  mb-3">
                                <label for="password" class="form-label">Password  <span style="color:red;">*</span></label>
                                <input type="password" name="password" id="password"  class="form-control border border-secondary" value="{{old('password')}}"
                                    placeholder="Please Enter the Password" >
                            </div>
                            <div class="col-12 col-md-6 col-lg-6  mb-3">
                                <label for="phone" class="form-label">Phone  <span style="color:red;">*</span></label>
                                <input type="text" name="phone" id="phone" class="form-control border border-secondary" maxlength="11" value="{{old('phone')}}"
                                    placeholder="Please Enter the Phone No">
                            </div>
                            <div class="col-12 col-md-6 col-lg-6  mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select name="status" id="status"  class="form-control border border-secondary">
                                    <option value="" selected disabled>-- Select Status --</option>
                                    <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive
                                    </option>
                                    <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pending
                                    </option>
                                </select>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6  mb-3">
                                <label for="profile_photo" class="form-label">Profile Image</label>
                                <input type="file" name="profile_photo" id="profile_photo"  class="form-control border border-secondary">
                            </div>

                             <div class="action-bar mt-2">
                                <a href="{{ route('users.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i>
                                    Back to List
                                </a>
                                  <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-check me-1"></i> Submit
                                    </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('plugin-scripts')
    <script src="{{ asset('assets/plugins/select2/select2.min.js') }}"></script>
@endpush

@push('custom-scripts')
    <script src="{{ asset('assets/js/select2.js') }}"></script>
@endpush