@extends('admin.layouts.admin-layout')
@section('title', 'Blog - Post')
@section('styles')
    <!--plugins-->
    <link href="{{ asset('admin/assets/vendors/DataTables/datatables.min.css') }}" rel="stylesheet" />
@endsection
@section('content')
    <div class="container">
        <div class="table-outer product-ourt pt-2">
            <div class="table-header">
                <h1>{{ $page_title }}</h1>
                <a href="{{ route('modules.create') }}" class="btn btn-primary mb-3">Add Module</a>
            </div>
            <div class="table-body mt-2">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Module Type</th>
                            <th>View Prefix</th>
                            <th>Title</th>
                            <th>Active</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($modules as $module)
                            <tr>
                                <td>{{ $module->name }}</td>
                                <td>{{ $module->module_type }}</td>
                                <td>{{ $module->view_prefix }}</td>
                                <td>{{ $module->title }}</td>
                                <td>{{ $module->is_active ? 'Yes' : 'No' }}</td>
                                <td>
                                    @if ($module->is_editable==1)
                                    <a href="{{ route('modules.edit', $module->id) }}"
                                        class="btn btn-sm btn-primary">Edit</a>
                                    <form action="{{ route('modules.destroy', $module->id) }}" method="POST"
                                        style="display:inline;">
                                        @csrf
                                        @method('POST')
                                        <button type="submit" class="btn btn-sm btn-danger"
                                            onclick="return confirm('Are you sure?')">Delete</button>
                                    </form>
                                    @else
                                    <a href="#" class="btn btn-sm btn-primary disabled">Edit</a>
                                    <a href="#" class="btn btn-sm btn-danger disabled">Delete</a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endsection
