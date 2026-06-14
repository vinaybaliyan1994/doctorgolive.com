@extends('admin.layouts.admin-layout')
{{-- header Section --}}
@section('header')
    @parent
@endsection
{{-- Content --}}
@section('content')
<div class="table-outer form-bg mt-4">

    <div class="card-body">
        <div class="mb-7">
            <div class="row align-items-center">
                <form  method="post" action="" class="actionForm w-100 needs-validation" novalidate>
                    {{ csrf_field() }}
                    <div class="col-lg-9 col-xl-12">
                        <div class="row align-items-center">
                            <div class="form-group col-md-12">
                                <label>Role Name</label>
                                <div>
                                    <input type="text" name="role" value="{{old('role')}}" class="form-control" placeholder="Enter User Role Name" required>
                                </div>
                            </div>
                            <div class="form-group col-md-12 text-center">
                                  <button type="submit" class="btn btn-success">Submit</button>
                            </div>

                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

{{-- Styles Section --}}
@section('styles')

@endsection

{{-- Scripts Section --}}
@section('scripts')
@endsection
