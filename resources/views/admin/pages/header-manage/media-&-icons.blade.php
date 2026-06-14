@extends('admin.layouts.admin-layout')
@section('title', 'Manage Media and Icons')

@section('styles')
    @parent
    <style>
        .card-header {
            background-color: #f8f9fa;
            border-bottom: 1px solid #dee2e6;
        }
        .input-group-text {
            min-width: 50px;
            justify-content: center;
        }
        .form-control:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }
        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
        }
        .btn-primary:hover {
            background-color: #0056b3;
            border-color: #004085;
        }
        .alert-success {
            padding: 10px;
            margin-top: 15px;
            border-radius: 4px;
        }
        .container-social, .container{
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        h5 {
            font-weight: 600;
            color: #343a40;
            margin-bottom: 20px;
        }
        .navbar {
            border-radius: 8px;
        }
        .logo-preview {
            max-width: 100%;
            height: auto;
            border: 1px solid #dee2e6;
            border-radius: 4px;
            padding: 5px;
        }
    </style>
@endsection

@section('content')
@parent
<div class="container-fluid py-4">
    @if(empty($media->id))
    <div class="card">
        <div class="card-body text-center">
            <form action="{{ route('activeIcon') }}" method="post">
                @csrf
                <button type="submit" name="active" class="btn btn-primary btn-lg">Activate Icons</button>
            </form>
        </div>
    </div>
    @else
    <div class="container-social mb-4">
        <h5>Manage Social Links</h5>
        <div class="row">
            <!-- Facebook -->
            <div class="col-md-4 mb-3">
                <div class="input-group input-group-sm">
                    <div class="input-group-prepend">
                        <span class="input-group-text"><i class="lni lni-facebook-original"></i></span>
                    </div>
                    <input type="text" data-id="1" data-column="facebook" class="form-control update" value="{{ $media->facebook ?? '' }}" placeholder="Facebook Link" name="facebook">
                </div>
            </div>
            <!-- WhatsApp -->
            <div class="col-md-4 mb-3">
                <div class="input-group input-group-sm">
                    <div class="input-group-prepend">
                        <span class="input-group-text"><i class="lni lni-whatsapp"></i></span>
                    </div>
                    <input type="text" data-id="1" data-column="whats_app" class="form-control update" value="{{ $media->whats_app ?? '' }}" placeholder="WhatsApp Number" name="whats_app">
                </div>
            </div>
            <!-- Twitter -->
            <div class="col-md-4 mb-3">
                <div class="input-group input-group-sm">
                    <div class="input-group-prepend">
                        <span class="input-group-text"><i class="lni lni-twitter"></i></span>
                    </div>
                    <input type="text" data-id="1" data-column="twitter" class="form-control update" value="{{ $media->twitter ?? '' }}" placeholder="Twitter Link" name="twitter">
                </div>
            </div>
            <!-- Instagram -->
            <div class="col-md-4 mb-3">
                <div class="input-group input-group-sm">
                    <div class="input-group-prepend">
                        <span class="input-group-text"><i class="lni lni-instagram"></i></span>
                    </div>
                    <input type="text" data-id="1" data-column="instagram" class="form-control update" value="{{ $media->instagram ?? '' }}" placeholder="Instagram Link" name="instagram">
                </div>
            </div>
            <!-- YouTube -->
            <div class="col-md-4 mb-3">
                <div class="input-group input-group-sm">
                    <div class="input-group-prepend">
                        <span class="input-group-text"><i class="lni lni-youtube"></i></span>
                    </div>
                    <input type="text" data-id="1" data-column="youtube" class="form-control update" value="{{ $media->youtube ?? '' }}" placeholder="YouTube Link" name="youtube">
                </div>
            </div>
            <!-- LinkedIn -->
            <div class="col-md-4 mb-3">
                <div class="input-group input-group-sm">
                    <div class="input-group-prepend">
                        <span class="input-group-text"><i class="lni lni-linkedin"></i></span>
                    </div>
                    <input type="text" data-id="1" data-column="linkedin" class="form-control update" value="{{ $media->linkedin ?? '' }}" placeholder="LinkedIn Link" name="linkedin">
                </div>
            </div>
            <!-- Pinterest -->
            <div class="col-md-4 mb-3">
                <div class="input-group input-group-sm">
                    <div class="input-group-prepend">
                        <span class="input-group-text"><i class="lni lni-pinterest"></i></span>
                    </div>
                    <input type="text" data-id="1" data-column="pinterest" class="form-control update" value="{{ $media->pinterest ?? '' }}" placeholder="Pinterest Link" name="pinterest">
                </div>
            </div>
            <!-- Mobile Number -->
            <div class="col-md-4 mb-3">
                <div class="input-group input-group-sm">
                    <div class="input-group-prepend">
                        <span class="input-group-text"><i class="lni lni-mobile"></i></span>
                    </div>
                    <input type="text" data-id="1" data-column="mobileNumber" class="form-control update" value="{{ $media->mobileNumber ?? '' }}" placeholder="Mobile Number" name="mobileNumber">
                </div>
            </div>
            <!-- Email -->
            <div class="col-md-4 mb-3">
                <div class="input-group input-group-sm">
                    <div class="input-group-prepend">
                        <span class="input-group-text"><i class="lni lni-envelope"></i></span>
                    </div>
                    <input type="text" data-id="1" data-column="emailID" class="form-control update" value="{{ $media->emailID ?? '' }}" placeholder="Email Address" name="emailID">
                </div>
            </div>
            <!-- Address -->
            <div class="col-md-12 mb-3">
                <label for="address" class="form-label">Footer Address</label>
                <textarea id="address" data-id="1" data-column="address" class="form-control update" rows="5" placeholder="Enter Address">{{ $media->address ?? '' }}</textarea>
            </div>
        </div>
    </div>

    <div class="container-social">
        <h5>Manage Logo</h5>
        <div class="row">
            <div class="col-md-4 mb-3">
                <form id="logoUpload" action="javascript:void(0)" enctype="multipart/form-data" method="POST">
                    @csrf
                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Upload Logo</span>
                        </div>
                        <input type="file" id="logo" name="logo" class="form-control">
                    </div>
                </form>
                <div class="input-group mb-3">
                    <div class="input-group-prepend">
                        <span class="input-group-text">Width</span>
                    </div>
                    <input id="width" data-id="1" data-column="width" type="text" class="form-control update width" value="{{ $media->width ?? '90px' }}">
                </div>
                <div class="input-group mb-3">
                    <div class="input-group-prepend">
                        <span class="input-group-text">Height</span>
                    </div>
                    <input id="height" data-id="1" data-column="height" type="text" class="form-control update height" value="{{ $media->height ?? 'auto' }}" placeholder="auto">
                </div>
            </div>
            <div class="col-md-8">
                <nav class="navbar navbar-expand-lg navbar-light bg-light">
                    <a class="navbar-brand" href="#">
                        <img id="logoView" class="logo-preview" width="{{ $media->width ?? '90px' }}" height="{{ $media->height ?? 'auto' }}" src="{{ $media->logo ? url('assets/images/logo/'.$media->logo) : asset('assets/images/web2progress.png') }}" alt="Logo Preview">
                    </a>
                    <div class="navbar-nav ml-3">
                        <a class="nav-item nav-link active" href="#">Home <span class="sr-only">(current)</span></a>
                        <a class="nav-item nav-link" href="#">Features</a>
                        <a class="nav-item nav-link" href="#">Pricing</a>
                    </div>
                </nav>
            </div>
        </div>
    </div>
    <p id="altMSG"></p>
    @endif
</div>
@endsection

@section('scripts')
@parent
<script>
    $(document).ready(function() {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $('#logoUpload').submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                type: 'POST',
                url: "{{ route('uloadLogo') }}",
                data: formData,
                cache: false,
                contentType: false,
                processData: false,
                success: (data) => {
                    this.reset();
                    $('#altMSG').html('<div class="alert alert-success">Logo uploaded successfully!</div>');
                    setTimeout(() => $('#altMSG').html(''), 5000);
                },
                error: function(data) {
                    console.log(data);
                    $('#altMSG').html('<div class="alert alert-danger">Error uploading logo.</div>');
                }
            });
        });

        $("#logo").on("change", function() {
            $("#logoUpload").submit();
            let reader = new FileReader();
            reader.onload = (e) => {
                $('.logo-preview').attr('src', e.target.result);
            }
            reader.readAsDataURL(this.files[0]);
        });

        function update_data(id, column_title, value) {
            $.ajax({
                url: "{{ route('updateIcon') }}",
                method: "POST",
                data: {
                    "_token": "{{ csrf_token() }}",
                    id: id,
                    column_title: column_title,
                    value: value
                },
                success: function(data) {
                    $('#altMSG').html('<div class="alert alert-success">' + data + '</div>');
                    setTimeout(() => $('#altMSG').html(''), 5000);
                },
                error: function() {
                    $('#altMSG').html('<div class="alert alert-danger">Error updating data.</div>');
                }
            });
        }

        $(document).on("keyup", '.update', function() {
            var id = $(this).data("id");
            var column_title = $(this).data("column");
            var value = $(this).val();
            update_data(id, column_title, value);
        });

        $(".logo-preview").attr('width', $(".width").val());
        $(".logo-preview").attr('height', $(".height").val());
        $(document).on('keyup', '.width', function() {
            $(".logo-preview").attr('width', $(this).val());
        });
        $(document).on('keyup', '.height', function() {
            $(".logo-preview").attr('height', $(this).val());
        });
    });
</script>
@endsection
