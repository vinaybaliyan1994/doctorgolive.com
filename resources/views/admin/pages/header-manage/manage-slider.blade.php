@extends('admin.layouts.admin-layout')
@section('title', 'Manage Sliders')

@section('styles')
    @parent
    <style>
        .card {
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .card-header {
            background-color: #f8f9fa;
            border-bottom: 1px solid #dee2e6;
        }
        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
        }
        .btn-primary:hover {
            background-color: #0056b3;
            border-color: #004085;
        }
        .btn-danger {
            background-color: #dc3545;
            border-color: #dc3545;
        }
        .btn-danger:hover {
            background-color: #c82333;
            border-color: #bd2130;
        }
        .drop-zone {
            border: 2px dashed #007bff;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            background-color: #f8f9fa;
            transition: background-color 0.3s, border-color 0.3s;
        }
        .drop-zone.dragover {
            background-color: #e9ecef;
            border-color: #0056b3;
        }
        .galleryAlbum {
            position: relative;
            overflow: hidden;
            border-radius: 8px;
            border: 1px solid #dee2e6;
            transition: transform 0.2s;
        }
        .galleryAlbum:hover {
            transform: scale(1.02);
        }
        .galleryAlbum img {
            width: 100%;
            height: 150px;
            object-fit: cover;
        }
        .galleryAlbum .delete {
            position: absolute;
            top: 10px;
            right: 10px;
            background-color: #dc3545;
            color: white;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            display: flex;
            z-index: 9;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background-color 0.2s;
        }
        .galleryAlbum .delete:hover {
            background-color: #c82333;
        }
        .activeSlide {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(255, 255, 255, 0.8);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            font-weight: bold;
            color: #343a40;
            cursor: pointer;
            border-radius: 8px;
        }
        .activeSlide.active {
            background-color: rgba(40, 167, 69, 0.8);
            color: white;
        }
        .form-control {
            border-radius: 4px;
            margin-bottom: 10px;
        }
        .alert {
            margin-top: 15px;
            border-radius: 4px;
        }
    </style>
@endsection

@section('content')
@parent
<div class="container-fluid py-4">
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="m-0 font-weight-bold text-primary">Upload Slider</h5>
            <small class="text-muted">Recommended Image Size: 1880x1057px</small>
        </div>
        <div class="card-body">
            <form id="uploadIMG" action="javascript:void(0)" enctype="multipart/form-data" method="POST">
                @csrf
                <div class="drop-zone mb-3" id="dropZone">
                    <p>Drag and drop images here or click to select files</p>
                    <input type="file" id="img" name="img[]" class=" " multiple accept="image/jpg,image/png,image/jpeg">
                </div>
            </form>
            <div id="imgView"></div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="m-0 font-weight-bold text-primary">Sliders</h5>
        </div>
        <div class="card-body p-4">
            <div class="row" id="slider">

            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
    @parent
    <script>
        $(document).ready(function() {
            // Load sliders
            $('#slider').load("{{ route('sliders.create') }}");

            // AJAX setup for CSRF
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // Drag and drop functionality
            const dropZone = $('#dropZone');
            const input = $('#img');

            dropZone.ConcurrentHashMap
                dropZone.on('dragover', function(e) {
                    e.preventDefault();
                    $(this).addClass('dragover');
                });

                dropZone.on('dragleave', function(e) {
                    e.preventDefault();
                    $(this).removeClass('dragover');
                });

                dropZone.on('drop', function(e) {
                    e.preventDefault();
                    $(this).removeClass('dragover');
                    const files = e.originalEvent.dataTransfer.files;
                    input[0].files = files;
                    $('#uploadIMG').submit();
                });

                dropZone.on('click', function() {
                    input.click();
                });

                // Form submission
                $('#uploadIMG').submit(function(e) {
                    e.preventDefault();
                    const formData = new FormData(this);
                    $('#imgView').html('<i class="fa fa-spinner fa-spin"></i> Uploading...');

                    $.ajax({
                        type: 'POST',
                        url: "{{ route('sliders.store') }}",
                        data: formData,
                        cache: false,
                        contentType: false,
                        processData: false,
                        success: (data) => {
                            this.reset();
                            $('#imgView').html('<div class="alert alert-success">' + data + '</div>');
                            $('#slider').load("{{ route('sliders.create') }}");
                            setTimeout(() => $('#imgView').html(''), 5000);
                        },
                        error: function(xhr) {
                            $('#imgView').html('<div class="alert alert-danger">Error uploading images.</div>');
                        }
                    });
                });

                input.on('change', function() {
                    $('#uploadIMG').submit();
                });

                // Update slider data
                function update_data(url, column_title, value) {
                    $.ajax({
                        url: url,
                        method: "PUT",
                        data: {
                            "_token": "{{ csrf_token() }}",
                            column_title: column_title,
                            value: value
                        },
                        success: function(data) {
                            if (data.status === true) {
                                $('#imgView').html('<div class="alert alert-success">' + data.message + '</div>');
                                setTimeout(() => $('#imgView').html(''), 5000);
                            }
                        },
                        error: function(xhr) {
                            $('#imgView').html('<div class="alert alert-danger">Error updating slider.</div>');
                        }
                    });
                }

                $(document).on("keyup", '.updateSlider', function() {
                    const url = $(this).data("url");
                    const column_title = $(this).data("column");
                    const value = $(this).val();
                    update_data(url, column_title, value);
                });

                // Delete slider
                $(document).on('click', '.delete', function() {
                    const id = $(this).data('id');
                    const url = $(this).data('url');
                    swal({
                        title: "Are you sure?",
                        text: "Once deleted, you will not be able to recover this slider!",
                        icon: "warning",
                        buttons: true,
                        dangerMode: true,
                    }).then((willDelete) => {
                        if (willDelete) {
                            $.ajax({
                                url: url,
                                method: "DELETE",
                                data: {
                                    "_token": "{{ csrf_token() }}"
                                },
                                success: function(data) {
                                    swal("Slider deleted successfully!", {
                                        icon: "success",
                                    });
                                    $(`#del${id}`).animate({
                                        backgroundColor: "#dc3545"
                                    }, "slow").animate({
                                        opacity: "hide"
                                    }, "slow");
                                    $('#slider').load("{{ route('sliders.create') }}");
                                },
                                error: function(xhr) {
                                    swal("Error deleting slider!", {
                                        icon: "error",
                                    });
                                }
                            });
                        } else {
                            swal("Slider is safe!");
                        }
                    });
                });

                // Toggle slider status
                $(document).on('click', '.activeSlide', function() {
                    const id = $(this).attr('id');
                    swal({
                        title: "Are you sure?",
                        text: "Change slider status?",
                        icon: "warning",
                        buttons: true,
                        dangerMode: true,
                    }).then((willChange) => {
                        if (willChange) {
                            $.ajax({
                                url: "{{ route('sliders.status') }}",
                                method: "POST",
                                data: {
                                    "_token": "{{ csrf_token() }}",
                                    id: id
                                },
                                success: function(data) {
                                    swal(data.message || "Status updated successfully!", {
                                        icon: "success",
                                    });
                                    $('#slider').load("{{ route('sliders.create') }}");
                                },
                                error: function(xhr) {
                                    swal("Error updating status!", {
                                        icon: "error",
                                    });
                                }
                            });
                        } else {
                            swal("Status unchanged!");
                        }
                    });
                });
            });
        </script>
    @endsection
