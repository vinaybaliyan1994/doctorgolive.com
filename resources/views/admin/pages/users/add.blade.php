@extends('admin.layouts.admin-layout')
{{-- Content --}}
@section('content')
    <div class="table-outer form-bg mt-4">

        <div class="card-body">
            <div class="mb-7">
                <div class="row align-items-center">

                    <form class="actionForm w-100 needs-validation" method="post" action="" novalidate>
                        @csrf
                        <div class="col-lg-9 col-xl-12">
                            <h5 class="font-weight-bold">Accoutn Information</h5>
                            <div class="row align-items-center">
                                <div class="form-group col-md-6">
                                    <label for="name">Name <span class="text-danger">*</span></label>
                                    <div>
                                        <input type="text" id="name" name="name" value="{{ old('name') }}"
                                            class="form-control" placeholder="Enter your name" required autocomplete="off">

                                    </div>
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="name">User Name <span class="text-danger">*</span></label>
                                    <div>
                                        <input type="text" id="user_name" name="user_name" value="{{ old('user_name') }}"
                                            class="form-control" placeholder="Enter user name" required autocomplete="off">
                                        {{-- <div class="invalid-feedback">
                                            Enter User Name
                                        </div> --}}
                                    </div>
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="email">Email <span class="text-danger">*</span></label>
                                    <div>
                                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                                            required autocomplete="off" class="form-control"
                                            placeholder="Enter Email/User Name">
                                    </div>

                                </div>

                                <div class="form-group col-md-6">
                                    <label for="mobile">Mobile No. <span class="text-danger">*</span></label>
                                    <div>
                                        <input name="mobile" type="text" pattern="^[0-9]{10,10}$" name="mobile"
                                            value="{{ old('mobile') }}" required autocomplete="off" class="form-control"
                                            placeholder="Enter Mobile Number">
                                    </div>
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="password">Password <span class="text-danger">*</span></label>
                                    <div><input id="password" type="password" name="password" class="form-control"
                                            placeholder="Enter Password" required autocomplete="off"></div>
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="role_id">User Role <span class="text-danger">*</span></label>
                                    @php
                                        $roles =
                                            auth()->user()->role_id == '1'
                                                ? explode(',', auth()->user()->role_assignment)
                                                : '';
                                    @endphp
                                    <select class="form-control" name="role_id" id="role_id" required autocomplete="off">
                                        <option value="">Select Role </option>

                                        @if ($roles = getSystemRoles($roles))
                                            @foreach ($roles as $role)
                                                <option value="{{ $role->id }}"
                                                    {{ runTimeSelection(old('role_id'), $role->uuid) }}>{{ $role->role }}
                                                </option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>

                                <div class="col-md-12  mt-2">
                                    <label for=""></label>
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
