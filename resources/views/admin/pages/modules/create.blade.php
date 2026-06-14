@extends('admin.layouts.admin-layout')
@section('title', 'Blog - Post')
@section('styles')
    <!--plugins-->
    <link href="{{ asset('admin/assets/vendors/DataTables/datatables.min.css') }}" rel="stylesheet" />
@endsection
@section('content')
    <div class="container">
        <div class="table-outer mt-2">
            <div class="table-body">
                <h1>{{ $page_title }}</h1>
                <form action="{{ route('modules.store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label>Name</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                        @error('name')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label>Module Type</label>
                        <input type="text" name="module_type" class="form-control" value="{{ old('module_type') }}" required>
                        @error('module_type')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label>View Prefix</label>
                        <input type="text" name="view_prefix" class="form-control" value="{{ old('view_prefix') }}"
                            required>
                        @error('view_prefix')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label>Title</label>
                        <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
                        @error('title')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label><input type="checkbox" name="is_active" value="1"
                                {{ old('is_active') ? 'checked' : '' }}>
                            Active</label>
                    </div>
                    <button type="submit" class="btn btn-primary">Save</button>
                </form>
            </div>
        </div>
    </div>
@endsection
