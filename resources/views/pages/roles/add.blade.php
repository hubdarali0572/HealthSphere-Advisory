@extends('layout.master')
@section('title', 'Add Role')

@push('plugin-styles')
<link href="{{ asset('assets/plugins/select2/select2.min.css') }}" rel="stylesheet" />

@section('content')
    @include('includes.messages')

    <nav class="page-breadcrumb mb-4">
        <h4 class="fw-bold"><i class="fas fa-plus-circle me-2 text-primary"></i>Add the Role</h4>
    </nav>

    <form action="{{ route('roles.store') }}" method="POST">
        @csrf

        <!-- Card 1: Role Name Input -->
        <div class="card shadow-sm border-0 mb-4 rounded-3">
            <div class="card-body p-4">
                <div class="col-12">
                    <label for="name" class="form-label fw-bold text-dark">Role Name</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-secondary-subtle text-primary">
                            <i class="fas fa-tag"></i>
                        </span>
                        <input id="name" class="form-control border-secondary-subtle px-3" name="name"
                            value="{{ old('name') }}" type="text" placeholder="e.g. Editor, Admin, Moderator" required>
                    </div>
                    <small class="text-muted mt-1 d-block">This name will be used to identify the group of
                        permissions.</small>
                </div>
            </div>
        </div>

        <!-- Section Title -->
        <h5 class="fw-bold mb-3 d-flex align-items-center">
            <i class="fas fa-user-shield me-2 text-primary"></i>
            Assign Permissions
        </h5>

        <!-- Dynamic Cards Row -->
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            @foreach ($groupedPermissions as $group => $items)
                @php
                    // Configuration for dynamic styling
                    $config = [
                        'user' => ['color' => '#0dcaf0', 'icon' => 'fa-users', 'title' => 'User Management'],
                        'category' => ['color' => '#0dcaf0', 'icon' => 'fa-layer-group', 'title' => 'Categories'],
                        'subcategory' => ['color' => '#0dcaf0', 'icon' => 'fa-indent', 'title' => 'Subcategories'],
                        'posts' => ['color' => '#0dcaf0', 'icon' => 'fa-newspaper', 'title' => 'Posts'],
                        'subscriptions' => ['color' => '#0dcaf0', 'icon' => 'fa-credit-card', 'title' => 'Subscriptions'],
                        'role' => ['color' => '#0dcaf0', 'icon' => 'fa-key', 'title' => 'Roles'],
                    ];
                    $module = $config[$group] ?? ['color' => '#0dcaf0', 'icon' => 'fa-check-square', 'title' => ucfirst($group)];
                @endphp

                <div class="col">
                    <div class="card h-100 shadow-sm border-0 permission-card overflow-hidden" >
                        <!-- Dynamic Header with Underline Style -->
                        <div class="card-header d-flex justify-content-between align-items-center py-3"
                            style="border-bottom: 3px solid {{ $module['color'] }}; background-color: #e1f5fe;">

                            <h6 class="mb-0 fw-bold" style="color: {{ $module['color'] }};">
                                <i class="fas {{ $module['icon'] }} me-2"></i> {{ $module['title'] }}
                            </h6>

                            <div class="form-check form-switch">
                                <input class="form-check-input select-all-module" type="checkbox" role="switch"
                                    title="Select All in this module">
                            </div>
                        </div>

                        <!-- Card Body -->
                        <div class="card-body">
                            @foreach ($items as $permission)
                                @php $isDelete = str_contains(strtolower($permission->name), 'delete'); @endphp

                                <div class="form-check hover-row">
                                    <input type="checkbox" name="permissions[]" value="{{ $permission->id }}"
                                        class="form-check-input group-checkbox shadow-none" id="perm-{{ $permission->id }}">
                                    <label class="form-check-label {{ $isDelete ? 'text-danger' : 'text-dark' }} cursor-pointer"
                                        for="perm-{{ $permission->id }}">
                                        {{ ucfirst($permission->name) }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach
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

    <style>
        /* Premium Look Enhancements */
        .permission-card {
            border-radius: 12px;
            transition: transform 0.2s, box-shadow 0.2s;
            border: 1px solid #e3e6f0 !important;
        }

        .permission-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1) !important;
        }

        .cursor-pointer {
            cursor: pointer;
        }

        .hover-row:hover {
            background: #f8f9fa;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Toggle all inside specific card
            document.querySelectorAll('.select-all-module').forEach(toggle => {
                toggle.addEventListener('change', function () {
                    const cardBody = this.closest('.card').querySelector('.card-body');
                    const checkboxes = cardBody.querySelectorAll('.group-checkbox');
                    checkboxes.forEach(cb => cb.checked = this.checked);
                });
            });

            // Update 'Master Switch' if user unchecks items manually
            document.querySelectorAll('.group-checkbox').forEach(cb => {
                cb.addEventListener('change', function () {
                    const card = this.closest('.card');
                    const switchInput = card.querySelector('.select-all-module');
                    const allChecked = card.querySelectorAll('.group-checkbox:not(:checked)').length === 0;
                    switchInput.checked = allChecked;
                });
            });
        });
    </script>

@endsection

@push('plugin-scripts')
    <script src="{{ asset('assets/plugins/select2/select2.min.js') }}"></script>
@endpush

@push('custom-scripts')
    <script src="{{ asset('assets/js/select2.js') }}"></script>
@endpush