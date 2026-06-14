@extends('admin.layouts.admin-layout')
@section('title', 'Edit - Post')

@section('styles')
    @parent
    <!-- Select2 CSS -->
    <link href="{{ asset('admin/assets/vendors/select2/dist/css/select2.min.css') }}" rel="stylesheet">
    <!-- Font Awesome for toolbar icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <!-- GrapesJS CSS -->
    <link rel="stylesheet" href="https://unpkg.com/grapesjs@0.21.10/dist/css/grapes.min.css">
    <style>
        .wp-block {
            max-width: 100% !important;
        }

        .sidenav {
            height: 100%;
            width: 350px;
            background-color: #ffffff;
            z-index: 999;
            position: fixed;
            top: 58px;
            padding: 10px;
            right: -350px;
            overflow-x: hidden;
            transition: 0.5s;
            padding-top: 60px;
        }

        .sidenav .closebtn {
            position: absolute;
            top: 0;
            width: 45px;
            height: 45px;
            padding: 12px;
            line-height: 20px;
            border-radius: 40px;
            text-align: center;
            background-color: #8aff75;
            right: 25px;
            font-size: 36px;
            z-index: 9;
            cursor: pointer;
        }

        #main {
            transition: margin-right .5s;
        }

        #blocks {
            width: 100%;
            padding: 10px;
            background: #f8f9fa;
            border: 1px solid #ddd;
            margin-top: 10px;
            min-height: 100px;
        }

        .gjs-block {
            padding: 10px;
            border: 1px solid #ccc;
            margin: 5px;
            cursor: move;
        }
    </style>
@endsection

@section('content')
    @parent
    <div class="p-2">
        <form class="actionAjaxForm" action="{{ route('module.edit', ['module' => $module, 'uuid' => $post->uuid]) }}"
            enctype="multipart/form-data" method="POST">
            @csrf
            <div id="main">
                <div class="row">
                    <div class="col-sm-9">
                        <div class="row">
                            <!-- Title -->
                            <div class="forms-inputs col-sm-6">
                                <span>Title*</span>
                                <input type="text"
                                    data-url="{{ route('module.ajaxUpdate', ['module' => $module, 'uuid' => $post->uuid]) }}"
                                    name="title" id="title" data-column="title" class="form-control update"
                                    value="{{ $post->title }}" autocomplete="off" required>
                                <div class="invalid-feedback">
                                    Enter Title
                                </div>
                                <p class="text-danger">{{ $errors->first('title') }}</p>
                            </div>
                            <!-- Slug -->
                            <div class="forms-inputs col-sm-6">
                                <span>SLUG*</span>
                                <input type="text"
                                    data-url="{{ route('module.ajaxUpdate', ['module' => $module, 'uuid' => $post->uuid]) }}"
                                    name="slug" id="slug" data-column="slug" class="form-control update"
                                    value="{{ $post->slug }}" autocomplete="off" required>
                                <div class="invalid-feedback">
                                    Enter slug
                                </div>
                                <p class="text-danger">{{ $errors->first('slug') }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-3 pt-4">
                        <div class="d-flex justify-content-center">
                            <div class="btn-group" role="group" aria-label="submit page">
                                <select name="status" id="status"
                                    data-url="{{ route('module.ajaxUpdate', ['module' => $module, 'uuid' => $post->uuid]) }}"
                                    data-column="status" class="btn btn-primary btn-sm clickUpdate">
                                    <option value="0" @if ($post->status == 0) selected @endif>Draft</option>
                                    <option value="1" @if ($post->status == 1) selected @endif>Publish
                                    </option>
                                </select>
                                <button type="submit" value="publish"
                                    class="btn btn-success btn-sm clickUpdate">Publish</button>
                                <a href="#" class="btn btn-primary btn-sm" onclick="openNav()">☰ OPEN SEO</a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Block Manager Container -->
                <div id="blocks"></div>
                <!-- GrapesJS Editor -->
                <div id="gjs"></div>
                <!-- Hidden input to store GrapesJS content -->
                <input type="hidden" name="details" id="gjs-content" value="{{ $post->details }}">
            </div>

            <!-- SEO Sidebar -->
            <div id="mySidenav" class="sidenav shadow">
                <span class="closebtn" onclick="closeNav()">×</span>
                <div>
                    <!-- SEO Title -->
                    <div class="mt-3">
                        <div class="forms-inputs">
                            <span class="mb-4">SEO Title</span>
                        </div>
                        <textarea data-url="{{ route('module.ajaxUpdate', ['module' => $module, 'uuid' => $post->uuid]) }}" name="meta_title"
                            data-column="meta_title" class="form-control update pt-3" rows="3" placeholder="Title..">{{ $post->meta_title ?? '' }}</textarea>
                    </div>
                    <!-- Keywords -->
                    <div class="mt-4">
                        <div class="forms-inputs">
                            <span class="mb-4">SEO Keywords</span>
                        </div>
                        @php
                            $keywords = json_decode($post->meta_keyword ?? '[]', true);
                        @endphp
                        <select class="select2-auto-tokenize form-control update pt-3 keyword" name="meta_keyword[]"
                            data-url="{{ route('module.ajaxUpdate', ['module' => $module, 'uuid' => $post->uuid]) }}"
                            data-column="meta_keyword" multiple="multiple" required>
                            @if (!empty($keywords))
                                @foreach ($keywords as $keyword)
                                    <option value="{{ $keyword }}" selected>{{ $keyword }}</option>
                                @endforeach
                            @endif
                        </select>
                        <span class="keyword-outer"><span id="keyword-miter">0</span> / 17</span>
                    </div>
                    <!-- Description -->
                    <div class="mt-4">
                        <div class="forms-inputs">
                            <span class="mb-4">SEO Description</span>
                        </div>
                        <textarea data-url="{{ route('module.ajaxUpdate', ['module' => $module, 'uuid' => $post->uuid]) }}"
                            name="meta_description" data-column="meta_description" class="form-control update pt-3 description" rows="5">{{ $post->meta_description ?? '' }}</textarea>
                        <span class="description-outer"><span id="description-miter"></span> / 155</span>
                    </div>
                    <!-- Category -->
                    <div class="form-group">
                        <label>SEO Category</label>
                        <small class="ml-2 mt-2 text-facebook">Separate multiple by <code>,</code>(comma) or
                            <code>enter</code> key</small>
                        @php
                            $blogCategory = App\Models\Post::where([
                                'post_type' => 'blog-category',
                                'status' => '1',
                            ])->get();
                        @endphp
                        <select class="select2-auto-tokenize2 form-control update" name="category_ids[]"
                            data-url="{{ route('module.ajaxUpdate', ['module' => $module, 'uuid' => $post->uuid]) }}"
                            data-column="category_ids" multiple="multiple" required>
                            @if (!empty($blogCategory))
                                @foreach ($blogCategory as $category)
                                    <option value="{{ $category->id }}"
                                        @if (!empty($post->category_ids)) @foreach (explode(',', $post->category_ids) as $post_category)
                                            {{ $post_category == $category->id ? 'selected' : '' }}
                                        @endforeach @endif>
                                        {{ $category->title }}
                                    </option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                    <!-- Tags -->
                    <div class="form-group">
                        <label>SEO Tags</label>
                        <small class="ml-2 mt-2 text-facebook">Separate multiple by <code>,</code>(comma) or
                            <code>enter</code> key</small>
                        @php
                            $blogTags = App\Models\Post::where(['post_type' => 'blog-tag', 'status' => '1'])->get();
                        @endphp
                        <select class="select2-auto-tokenize2 form-control update" name="tag_ids[]"
                            data-url="{{ route('module.ajaxUpdate', ['module' => $module, 'uuid' => $post->uuid]) }}"
                            data-column="tag_ids" multiple="multiple" required>
                            @if (!empty($blogTags))
                                @foreach ($blogTags as $tag)
                                    <option value="{{ $tag->id }}"
                                        @if (!empty($post->tag_ids)) @foreach (explode(',', $post->tag_ids) as $post_tag)
                                            {{ $post_tag == $tag->id ? 'selected' : '' }}
                                        @endforeach @endif>
                                        {{ $tag->title }}
                                    </option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                    <!-- Thumbnail -->
                    <div class="card border-dark mb-4 mt-3">
                        <div class="card-header bg-dark text-light d-flex justify-content-between">
                            <h5 class="text-white">Thumbnail</h5>
                        </div>
                        <div class="card-body">
                            <p><small class="text-facebook">Images will be resized into 626x417px</small></p>
                            <div class="row element">
                                <div class="col-md-3 imageItem">
                                    <div class="payment-method-item">
                                        <div class="payment-method-header d-flex flex-wrap">
                                            <div class="thumb" style="position: relative;">
                                                <div class="avatar-preview">
                                                    <div class="profilePicPreview"
                                                        style="background-image: url({{ $post->thumbnail }})"></div>
                                                </div>
                                                <div class="avatar-edit">
                                                    <input type="hidden" id="uuid" name="uuid"
                                                        value="{{ $post->uuid }}">
                                                    <input id="thumbnail1" type="text" name="thumbnail"
                                                        data-url="{{ route('module.ajaxUpdate', ['module' => $module, 'uuid' => $post->uuid]) }}"
                                                        data-column="thumbnail" value="{{ $post->thumbnail }}"
                                                        class="profilePicUpload update">
                                                    <label data-input="thumbnail1" class="bg-primary lfm"><i
                                                            class="fa fa-pencil-square-o" aria-hidden="true"></i></label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection



@section('scripts')
    <script src="{{ asset('admin/assets/vendors/select2/dist/js/select2.min.js') }}"></script>
    <script src="{{ url('vendor/laravel-filemanager/js/stand-alone-button.js') }}"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://unpkg.com/grapesjs@0.21.10/dist/grapes.min.js"></script>
    <script src="https://unpkg.com/grapesjs-preset-webpage@1.0.3"></script>
    <script src="https://unpkg.com/grapesjs-blocks-basic@1.0.2"></script>


    @php
    try {
        $initialAssets = \App\Models\Asset::all()->map(function ($asset) {
            return [
                'type' => $asset->type,
                'src' => $asset->url,
                'name' => $asset->name,
                'height' => $asset->height,
                'width' => $asset->width,
            ];
        })->toArray();
    } catch (\Exception $e) {
        \Log::error('Error loading assets: ' . $e->getMessage());
        $initialAssets = [];
    }

    try {
        $dynamicBlocks = \App\Models\Block::all()->map(function ($block) {
            return [
                'id' => $block->block_id,
                'label' => $block->label,
                'category' => $block->category,
                'content' => htmlentities($block->content, ENT_QUOTES, 'UTF-8'),
                'media' => htmlentities($block->media, ENT_QUOTES, 'UTF-8'),
                'attributes' => $block->attributes,
            ];
        })->toArray();
    } catch (\Exception $e) {
        \Log::error('Error loading blocks: ' . $e->getMessage());
        $dynamicBlocks = [];
    }

    try {
        $details = $post->details ? json_decode($post->details, true) : [];
        $componentHtml = $details['html'] ?? '';
        $componentCss = $details['css'] ?? '';
    } catch (\Exception $e) {
        \Log::error('Error loading post details: ' . $e->getMessage());
        $componentHtml = '';
        $componentCss = '';
    }
    @endphp

    <script>
    const initialAssets = @json($initialAssets);
    const dynamicBlocks = @json($dynamicBlocks);

    const editor = grapesjs.init({
        container: '#gjs',
        height: '600px',
        width: '100%',
        plugins: ['gjs-preset-webpage', 'gjs-blocks-basic'],
        pluginsOpts: {
            'gjs-preset-webpage': {},
            'gjs-blocks-basic': {}
        },
        blockManager: {
            appendTo: '#blocks',
            blocks: [
                ...dynamicBlocks,
                {
                    id: 'button',
                    label: 'Button',
                    category: 'Basic',
                    media: `<svg style="width:24px;height:24px" viewBox="0 0 24 24"><path d="M4,6H20V16H4M20,2A2,2 0 0,1 22,4V16A2,2 0 0,1 20,18H4A2,2 0 0,1 2,16V4A2,2 0 0,1 4,2Z"/></svg>`,
                    content: `<button class="btn btn-primary">Click Me</button>`
                },
                {
                    id: 'form',
                    label: 'Form',
                    category: 'Forms',
                    media: `<svg style="width:24px;height:24px" viewBox="0 0 24 24"><path d="M5,3H19A2,2 0 0,1 21,5V19A2,2 0 0,1 19,21H5A2,2 0 0,1 3,19V5A2,2 0 0,1 5,3M7,7V9H17V7H7M7,11V13H17V11H7M7,15V17H13V15H7Z"/></svg>`,
                    content: `<form><div class="form-group"><label>Name</label><input type="text" class="form-control" placeholder="Enter name"></div><button type="submit" class="btn btn-primary">Submit</button></form>`
                },
                {
                    id: 'two-column',
                    label: '2 Columns',
                    category: 'Layout',
                    media: `<svg style="width:24px;height:24px" viewBox="0 0 24 24"><path d="M3,3H21V21H3V3M5,5V19H11V5H5M13,5V19H19V5H13Z"/></svg>`,
                    content: `<div style="display: flex;"><div style="flex: 1; padding: 10px;">Column 1</div><div style="flex: 1; padding: 10px;">Column 2</div></div>`
                }
            ]
        },
        assetManager: {
            upload: '{{ route('upload.assets') }}',
            uploadName: 'files',
            multiUpload: true,
            assets: initialAssets,
            autoAdd: 1,
            dropzone: 1,
            openAssetsOnDrop: 1
        },
        components: @json($componentHtml),
        style: @json($componentCss)
    });

    editor.on('asset:upload:start', () => console.log('Upload started'));
    editor.on('asset:upload:end', () => console.log('Upload ended'));
    editor.on('asset:upload:error', (err) => console.error('Upload error:', err));
    editor.on('asset:upload:response', (response) => console.log('Upload response:', response));

    editor.Commands.add('create-block', {
        run(editor) {
            const name = prompt('Enter block name:');
            if (!name) return;
            const selected = editor.getSelected();
            if (!selected) return alert('Select a component first');

            const content = selected.toHTML();
            const css = editor.getCss({ component: selected });

            $.ajax({
                url: '{{ route('blocks.store') }}',
                method: 'POST',
                data: {
                    block_id: name.toLowerCase().replace(/\s+/g, '-'),
                    label: name,
                    category: 'Custom',
                    content: `<style>${css}</style>${content}`,
                    media: `<svg style="width:24px;height:24px" viewBox="0 0 24 24"><path d="M12,2A10,10 0 0,1 22,12A10,10 0 0,1 12,22A10,10 0 0,1 2,12A10,10 0 0,1 12,2Z"/></svg>`,
                    attributes: { class: 'gjs-block-custom' },
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    editor.BlockManager.add(response.block_id, {
                        label: response.label,
                        category: response.category,
                        content: response.content,
                        media: response.media,
                        attributes: response.attributes
                    });
                    alert('Block created!');
                },
                error: function(xhr) {
                    alert('Error creating block: ' + xhr.responseJSON.message);
                }
            });
        }
    });

    editor.on('component:selected', (component) => {
        component.set('toolbar', [
            ...component.get('toolbar'),
            {
                id: 'create-block',
                label: 'Create Block',
                command: 'create-block',
                attributes: { class: 'fa fa-plus' }
            }
        ]);
    });

    const form = document.querySelector('.actionAjaxForm');
    const contentInput = document.querySelector('#gjs-content');
    form.addEventListener('submit', () => {
        const content = JSON.stringify({ html: editor.getHtml(), css: editor.getCss() });
        contentInput.value = content;
    });

    $(document).ready(function() {
        $('.actionAjaxForm').on('submit', function(e) {
            e.preventDefault();
            $.ajax({
                url: $(this).attr('action'),
                method: 'POST',
                data: new FormData(this),
                contentType: false,
                processData: false,
                success: function(response) {
                    alert('Post updated successfully!');
                    window.location.href = '{{ route('module.index', ['module' => $module]) }}';
                },
                error: function(xhr) {
                    alert('Error updating post: ' + xhr.responseJSON.message);
                }
            });
        });
    });
    </script>
    
    <script>
        // Sidebar toggle
        function openNav() {
            document.getElementById("mySidenav").style.right = "0px";
        }

        function closeNav() {
            document.getElementById("mySidenav").style.right = "-350px";
        }

        // Select2 initialization
        $(document).ready(function() {
            $(".select2-auto-tokenize2").select2({
                tags: false,
                tokenSeparators: [',']
            });
            $(".select2-auto-tokenize").select2({
                tags: true,
                tokenSeparators: [',']
            });
        });

        $('.sidebar-mini').addClass('sidebar-collapse');

        // Laravel Filemanager
        $('.lfm').filemanager('image');
        $('#thumbTR').filemanager('image', {
            prefix: "{{ env('PREFIX_FILEMANAGER') }}"
        });
        $('#lfm').filemanager('image', {
            prefix: "{{ env('PREFIX_FILEMANAGER') }}"
        });

        // File upload preview
        function proPicURL(input) {
            const imageUrl = $(input).val();
            if (imageUrl) {
                const preview = $(input).parents('.thumb').find('.profilePicPreview');
                $(preview).css('background-image', `url(${imageUrl})`);
                $(preview).addClass('has-image');
                $(preview).hide();
                $(preview).fadeIn(65);
            } else {
                alert('Please enter a valid image URL.');
            }
        }

        $(document).on('change', '.profilePicUpload', function() {
            proPicURL(this);
        });

        // SEO Keywords
        const keyTarget = '.keyword';
        $(keyTarget).select2({
            tags: true,
            tokenSeparators: [',']
        });

        function updateKeywordMeter() {
            const keyLength = $(keyTarget).val()?.length || 0;
            $('#keyword-miter').text(keyLength);
            const select2Selection = $(keyTarget).next('.select2-container').find('.select2-selection');
            let borderImage = '';
            if (keyLength < 2) {
                borderImage =
                    'linear-gradient(to right, #da9f9f 25%, #cceaea 25%, #cceaea 50%, #cceaea 50%, #cceaea 75%, #cceaea 75%) 5';
            } else if (keyLength <= 6) {
                borderImage =
                    'linear-gradient(to right, #f6c23e 25%, #f6c23e 25%, #cceaea 50%, #cceaea 50%, #cceaea 75%, #cceaea 75%) 5';
            } else if (keyLength <= 10) {
                borderImage =
                    'linear-gradient(to right, #f6c23e 25%, #f6c23e 25%, #1cc88a 50%, #1cc88a 50%, #cceaea 75%, #cceaea 75%) 5';
            } else if (keyLength <= 14) {
                borderImage =
                    'linear-gradient(to right, #11a616 25%, #11a616 25%, #4effb5 50%, #3ef69a 50%, #65f1b0 75%, #62efad 75%) 5';
            } else if (keyLength <= 17) {
                borderImage =
                    'linear-gradient(to right, #11a616 25%, #11a616 25%, #11a616 50%, #11a616 50%, #19ad24 75%, #11a616 75%) 5';
            } else {
                borderImage =
                    'linear-gradient(to right, rgb(255 0 0) 25%, rgb(255 0 0) 25%, rgb(255 33 0) 50%, rgb(255 9 0) 50%, rgb(255 0 0) 75%, rgb(255 1 0) 75%) 5 / 1 / 0 stretch';
            }
            select2Selection.css({
                'border-width': '2px',
                'border-style': 'solid',
                'border-image': borderImage,
                'border-image-slice': 1
            });
        }

        updateKeywordMeter();
        $(keyTarget).on('change', updateKeywordMeter);

        // SEO Description
        const descTarget = '.description';

        function updateDescMeter() {
            const descLength = $(descTarget).val().length;
            $('#description-miter').text(descLength);
            let borderImage = '';
            if (descLength < 32) {
                borderImage =
                    'linear-gradient(to right, #da9f9f 25%, #cceaea 25%, #cceaea 50%, #cceaea 50%, #cceaea 75%, #cceaea 75%) 5';
            } else if (descLength <= 64) {
                borderImage =
                    'linear-gradient(to right, #f6c23e 25%, #f6c23e 25%, #cceaea 50%, #cceaea 50%, #cceaea 75%, #cceaea 75%) 5';
            } else if (descLength <= 96) {
                borderImage =
                    'linear-gradient(to right, #f6c23e 25%, #f6c23e 25%, #1cc88a 50%, #1cc88a 50%, #cceaea 75%, #cceaea 75%) 5';
            } else if (descLength <= 128) {
                borderImage =
                    'linear-gradient(to right, #11a616 25%, #11a616 25%, #4effb5 50%, #3ef69a 50%, #65f1b0 75%, #62efad 75%) 5';
            } else if (descLength <= 155) {
                borderImage =
                    'linear-gradient(to right, #11a616 25%, #11a616 25%, #11a616 50%, #11a616 50%, #19ad24 75%, #11a616 75%) 5';
            } else {
                borderImage =
                    'linear-gradient(to right, rgb(255 0 0) 25%, rgb(255 0 0) 25%, rgb(255 33 0) 50%, rgb(255 9 0) 50%, rgb(255 0 0) 75%, rgb(255 1 0) 75%) 5 / 1 / 0 stretch';
            }
            $(descTarget).css({
                'border-width': '2px',
                'border-style': 'solid',
                'border-image': borderImage,
                'border-image-slice': 1
            });
        }

        updateDescMeter();
        $(descTarget).on('keyup', updateDescMeter);

        // CSRF for AJAX
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
    </script>
@endsection
