@extends('admin.layouts.admin-layout')
{{-- Content --}}
@section('content')
    <div class="table-outer form-bg mt-4">

        <div class="card-body">
            <div class="mb-7">
                <div class="row align-items-center">

                    <form method="POST" action="" class="w-100 needs-validation" novalidate>
                        {{ csrf_field() }}
                        <div class="col-lg-9 col-xl-12">
                            <h5 class="font-weight-bold">Accoutn Information</h5>
                            <div class="row align-items-center">
                                <div class="form-group col-md-6">
                                    <label>Name</label>
                                    <div><input type="text" name="name" value="{{ $details->name }}"
                                            required="required" class="form-control" placeholder="Enter User Name"></div>
                                </div>
                                <div class="form-group col-md-6">
                                    <label>Email </label>
                                    <div><input type="email" name="email" value="{{ $details->email }}" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,4}$"    required="required" class="form-control" placeholder="Enter Email"></div>
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="user_name">User Name* </label>
                                    <div><input type="text" id="user_name" name="user_name" value="{{$details->user_name }}"
                                            required="required" class="form-control" placeholder="Enter User Name">
                                    </div>
                                </div>


                                <div class="form-group col-md-6">
                                    <label>Mobile No.</label>
                                    <div><input type="text" name="mobile"  pattern="^[0-9]{10,10}$" value="{{ $details->mobile }}"
                                            required="required" class="form-control" placeholder="Enter Mobile Number">
                                    </div>
                                </div>
                                <!-- <div class="form-group col-md-6">
                                                                        <label>Password </label>
                                                                        <div><input type="password" name="password" value="{{ $details->password }}" required="required" class="form-control" placeholder="Enter Password"></div>
                                                                    </div> -->
                                <div class="form-group col-md-6">
                                    <label>User Role</label>

                                    <select class="form-control" name="role_id" id="role_id" required="required">
                                        <option value="">Select Role</option>
                                        @if ($roles = getSystemRoles())
                                            @foreach ($roles as $role)
                                                <option value="{{ $role->id }}"
                                                    {{ runTimeSelection($details->role_id, $role->id) }}>{{ $role->role }}
                                                </option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12  mt-2">
                                    <label for=""></label>
                                    <button class="btn btn-success">Update</button>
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
