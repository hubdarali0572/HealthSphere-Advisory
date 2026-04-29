@extends('layout.master')

@push('plugin-styles')
    <link href="{{ asset('assets/plugins/select2/select2.min.css') }}" rel="stylesheet" />
@endpush

@section('content')
    @include('includes.messages')

 <nav class="page-breadcrumb">
    <h4 class="card-title">Edit the Role: {{ $role->name }}</h4>
</nav>

<div class="row">
    <div class="col-md-12">
        <form action="{{ route('roles.update', $role->id) }}" method="POST">
            @csrf
            @method('PUT')

            <!-- Role Name Card -->
            <div class="card mb-4 border-0 shadow-sm">
                <div class="card-body">
                    <label for="name" class="form-label fw-bold">Role Name</label>
                    <input id="name" class="form-control border-secondary" name="name"
                        value="{{ old('name', $role->name) }}" type="text" placeholder="Please Enter Role Name" required>
                </div>
            </div>

            <h5 class="fw-bold mb-3">Assign Permissions</h5>

            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                @foreach ($groupedPermissions as $group => $items)
                    @php
                        // UI Config based on group name
                        $config = [
                            'user' => ['color' => '#0dcaf0', 'icon' => 'fa-user-shield', 'title' => 'User Management'],
                            'category' => ['color' => '#0dcaf0', 'icon' => 'fa-tags', 'title' => 'Categories'],
                            'subcategory' => ['color' => '#0dcaf0', 'icon' => 'fa-indent', 'title' => 'Subcategories'],
                            'posts' => ['color' => '#0dcaf0', 'icon' => 'fa-file-alt', 'title' => 'Post Management'],
                            'subscriptions' => ['color' => '#0dcaf0', 'icon' => 'fa-credit-card', 'title' => 'Subscriptions'],
                            'role' => ['color' => '#0dcaf0', 'icon' => 'fa-key', 'title' => 'Role Management'],
                        ];
                        $style = $config[$group] ?? ['color' => '#6e707e', 'icon' => 'fa-shield-alt', 'title' => ucfirst($group)];
                        
                        // Check if ALL permissions in this card are already assigned to this role
                        $allChecked = count(array_intersect($items->pluck('id')->toArray(), $roleHasPermissions)) == count($items);
                    @endphp

                    <div class="col">
                        <div class="card h-100 shadow-sm border-0 permission-card" style="border-radius: 12px; overflow: hidden;">
                            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center" 
                                 style="border-bottom: 3px solid {{ $style['color'] }}">
                                
                                <h6 class="mb-0 fw-bold" style="color: {{ $style['color'] }}">
                                    <i class="fas {{ $style['icon'] }} me-2"></i> {{ $style['title'] }}
                                </h6>
                                
                                <div class="form-check form-switch">
                                    <!-- This switch starts 'checked' if all items inside are checked -->
                                    <input class="form-check-input select-all-module" type="checkbox" {{ $allChecked ? 'checked' : '' }}>
                                </div>
                            </div>
                            <div class="card-body p-4">
                                @foreach($items as $permission)
                                    @php 
                                        $isDelete = str_contains(strtolower($permission->name), 'delete'); 
                                        $isChecked = in_array($permission->id, $roleHasPermissions);
                                    @endphp
                                    <div class="form-check mb-2">
                                        <input type="checkbox" name="permissions[]"
                                               value="{{ $permission->id }}" 
                                               class="form-check-input module-checkbox"
                                               id="perm-{{ $permission->id }}"
                                               {{ $isChecked ? 'checked' : '' }}>
                                        
                                        <label class="form-check-label {{ $isDelete ? 'text-danger' : '' }}" 
                                               for="perm-{{ $permission->id }}" style="cursor: pointer; font-size: 0.9rem;">
                                            {{ ucfirst($permission->name) }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="action-bar mt-4 mb-5">
                <a href="{{ route('roles.index') }}" class="btn btn-secondary px-4 me-2">
                    <i class="fas fa-arrow-left"></i> Back to List
                </a>
                <button type="submit" class="btn btn-primary px-4 shadow-sm">
                    <i class="fas fa-check me-1"></i> Update Role
                </button>
            </div>
        </form>
    </div>
</div>

<style>
    /* Styling for the exact modern look */
    .permission-card { transition: all 0.25s ease; border: 1px solid #f0f0f0 !important; }
    .permission-card:hover { transform: translateY(-2px); box-shadow: 0 12px 20px rgba(0,0,0,0.08) !important; }
    .form-switch .form-check-input { width: 2.5em; height: 1.2em; cursor: pointer; }
    .card-header h6 { font-size: 15px; letter-spacing: 0.3px; }
</style>

<script>
    // Logic for Toggle-All switches
    document.querySelectorAll('.select-all-module').forEach(toggle => {
        toggle.addEventListener('change', function() {
            const container = this.closest('.card');
            const checkboxes = container.querySelectorAll('.module-checkbox');
            checkboxes.forEach(cb => cb.checked = this.checked);
        });
    });

    // Auto-uncheck 'Master Toggle' if one item inside is unchecked
    document.querySelectorAll('.module-checkbox').forEach(cb => {
        cb.addEventListener('change', function() {
            const container = this.closest('.card');
            const masterToggle = container.querySelector('.select-all-module');
            const allChecked = container.querySelectorAll('.module-checkbox:not(:checked)').length === 0;
            masterToggle.checked = allChecked;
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