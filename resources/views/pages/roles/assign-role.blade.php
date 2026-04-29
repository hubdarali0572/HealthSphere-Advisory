@extends('layout.master')
@section('title', 'Assign Role')

@push('plugin-styles')
    <link href="{{ asset('assets/plugins/select2/select2.min.css') }}" rel="stylesheet" />
@endpush

@section('content')
    @include('pages.includes.messages')

    <h4 class="fw-bold"><i class="fas fa-plus-circle me-2 text-primary"></i>Assign Role</h4>
    <div class="row mt-2">
        <div class="col-md-12 grid-margin">
            <div class="card">
                <div class="card-body">
                    <form id="signupForm" action="{{ route('assign.role') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-sm-12 col-md-6 col-lg-6 mb-3">
                                <label class="form-group mb-2" for="user_id"><Strong>User</Strong></label>
                                <select name="user_id[]" id="user_id" class="js-example-basic-multiple form-select"
                                    multiple="multiple" required>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-sm-12 col-md-6 col-lg-6 mb-3">
                                <label class="form-group mb-2" for="role"><Strong>Role</Strong></label>
                                <select name="role" id="role" class="form-control border border-dark" required>
                                    <option value="" disabled selected>- Please Select -</option>
                                    @foreach($roles as $role)
                                        <option value="{{ $role->name }}">{{ $role->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="action-bar mt-2">
                            <a href="{{ route('roles.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i>
                                Back to List
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-check me-1"></i> Submit
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('plugin-scripts')
    <script src="{{ asset('assets/plugins/jquery-validation/jquery.validate.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/select2/select2.min.js') }}"></script>
@endpush

@push('custom-scripts')
    <script src="{{ asset('assets/js/form-validation.js') }}"></script>
    <script src="{{ asset('assets/js/select2.js') }}"></script>
@endpush