<?php

namespace App\Http\Controllers\admin;

use App\Models\Post;
use App\Models\Module;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Validator;

class ModuleController extends Controller
{
    // protected $moduleConfig = [
    //     'blogs' => [
    //         'post_type' => 'blog',
    //         'viewPrefix' => 'admin.pages.posts',
    //         'title' => 'Blog Posts'
    //     ],
    //     'pages' => [
    //         'post_type' => 'page',
    //         'viewPrefix' => 'admin.pages.pages',
    //         'title' => 'Page'
    //     ],
    //     'blog-categories' => [
    //         'post_type' => 'blog-category',
    //         'viewPrefix' => 'admin.pages.categories',
    //         'title' => 'Blog Categories'
    //     ],
    //     'blog-tags' => [
    //         'post_type' => 'blog-tag',
    //         'viewPrefix' => 'admin.pages.categories',
    //         'title' => 'Blog tags'
    //     ],
    //     'tour-categories' => [
    //         'post_type' => 'tour-category',
    //         'viewPrefix' => 'admin.pages.categories',
    //         'title' => 'Tour Categories'
    //     ],
    //     'locations' => [
    //         'post_type' => 'location',
    //         'viewPrefix' => 'admin.pages.categories',
    //         'title' => 'Location'
    //     ]
    // ];

    /**
     * Get module configuration.
     */
    // protected function getModuleConfig(string $module)
    // {
    //     if (!isset($this->moduleConfig[$module])) {
    //         abort(404, 'Invalid module');
    //     }
    //     return $this->moduleConfig[$module];
    // }
    /**
     * Get module configuration.
     */
    protected function getModuleConfig(string $module)
    {
        $moduleConfig = Module::where('name', $module)->where('is_active', 1)->first();
        if (!$moduleConfig) {
            abort(404, 'Invalid module');
        }
        return [
            'module_type' => $moduleConfig->module_type,
            'viewPrefix' => $moduleConfig->view_prefix,
            'title' => $moduleConfig->title,
        ];
    }
    /**
     * Display a listing of posts.
     */
    public function index(Request $request, $module)
    {

        try {
            $config = $this->getModuleConfig($module);
            $page_title = $config['title'];
            $breadcrumbs = [['title' => $page_title, 'url' => '']];

            if ($request->ajax()) {

                $post = Post::where('post_type', $config['module_type'])->select('*')->latest('created_at');
                return DataTables::of($post)
                    ->addIndexColumn()
                    ->addColumn('status', function ($row) {
                        $checked = $row->status == 1 ? 'checked' : '';
                        return '<input type="checkbox" class="changStatus nativeCheckbox" data-url="' . route('module.updateStatus', ['module' => request()->route('module')]) . '" data-id="' . $row->uuid . '" data-column="status" netliva-switch data-active-text="Active" data-passive-text="InActive" data-active-color="#0A0" data-passive-color="#C00" ' . $checked . '>';
                    })
                    ->addColumn('home', function ($row) {
                        $checked = $row->home == 1 ? 'checked' : '';
                        return '<input type="checkbox" class="changStatus nativeCheckbox" data-url="' . route('module.updateStatus', ['module' => request()->route('module')]) . '" data-id="' . $row->uuid . '" data-column="home" netliva-switch data-active-text="Active" data-passive-text="InActive" data-active-color="#0A0" data-passive-color="#C00" ' . $checked . '>';
                    })
                    ->addColumn('header', function ($row) {
                        $checked = $row->header == 1 ? 'checked' : '';
                        return '<input type="checkbox" class="changStatus nativeCheckbox" data-url="' . route('module.updateStatus', ['module' => request()->route('module')]) . '" data-id="' . $row->uuid . '" data-column="header" netliva-switch data-active-text="Active" data-passive-text="InActive" data-active-color="#0A0" data-passive-color="#C00" ' . $checked . '>';
                    })
                    ->addColumn('footer', function ($row) {
                        $checked = $row->footer == 1 ? 'checked' : '';
                        return '<input type="checkbox" class="changStatus nativeCheckbox" data-url="' . route('module.updateStatus', ['module' => request()->route('module')]) . '" data-id="' . $row->uuid . '" data-column="footer" netliva-switch data-active-text="Active" data-passive-text="InActive" data-active-color="#0A0" data-passive-color="#C00" ' . $checked . '>';
                    })
                    ->addColumn('action', function ($row) use ($module) {
                        return '<div class="btn-group">' .
                            '<a href="' . route('module.edit', ['module' => $module, 'uuid' => $row->uuid]) . '" class="btn btn-sm btn-primary btn-icon" title="Edit"><i class="fa fa-edit"></i> Edit</a>' .
                            '<a href="javascript:void(0)" data-url="' . route('module.delete', ['module' => $module, 'uuid' => $row->uuid]) . '" class="btn btn-sm btn-danger btn-icon dataDelete" title="Delete"><i class="fa fa-trash"></i> Delete</a>' .
                            '</div>';
                    })
                    ->rawColumns(['status', 'home', 'header', 'footer', 'action'])
                    ->make(true);
            }

            return view("{$config['viewPrefix']}.list", compact('page_title', 'breadcrumbs', 'module'));
        } catch (\Exception $e) {
            Log::error("Index Error [$module]: " . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to load posts');
        }
    }

    /**
     * Show the form for creating a new post or store it.
     */
    public function add(Request $request, $module)
    {
        $config = $this->getModuleConfig($module);
        $page_title = "Add {$config['title']}";
        $breadcrumbs = [
            ['title' => $config['title'], 'url' => route('module.index', ['module' => $module])],
            ['title' => 'Add', 'url' => '']
        ];

        if ($request->isMethod('post')) {
            // Validation rules
            $validator = Validator::make($request->all(), [
                'title' => 'required|unique:posts,title,NULL,uuid,post_type,' . $config['module_type'],
                'slug' => 'required|unique:posts,slug,NULL,uuid,post_type,' . $config['module_type'],
                'meta_title' => 'nullable|string|max:255',
                'meta_description' => 'nullable|string|max:1000',
                'meta_keyword' => 'nullable|array|min:1',
                'meta_keyword.*' => 'nullable|string',
                'thumbnail' => 'nullable|string',
                'short_description' => 'nullable|string',
                'details' => 'nullable|string',
                'category_ids' => 'nullable|array',
                'tag_ids' => 'nullable|array',
                'status' => 'nullable|boolean',
                'home' => 'nullable|boolean',
                'header' => 'nullable|boolean',
                'footer' => 'nullable|boolean',
            ]);

            // If validation fails
            if ($validator->fails()) {
                return $request->expectsJson() || $request->ajax()
                    ? response()->json(['status' => 'error', 'errors' => $validator->errors()], 422)
                    : Redirect::back()->withErrors($validator)->withInput();
            }

            try {
                DB::beginTransaction();
                $post = new Post();
                $post->uuid = Str::uuid()->toString();
                $post->post_type = $config['module_type'];

                // Mass assignable attributes
                $post->fill([
                    'title' => $request->title,
                    'slug' => $request->slug,
                    'thumbnail' => $request->thumbnail,
                    'meta_title' => $request->meta_title,
                    'meta_description' => $request->meta_description,
                    'meta_keyword' => $request->has('meta_keyword') ? json_encode($request->meta_keyword) : null,
                    'short_description' => $request->short_description,
                    'details' => $request->details,
                    'created_by' => auth()->user()->id,
                    'status' => $request->filled('status') ? '1' : '0',
                    'home' => $request->filled('home') ? '1' : '0',
                    'header' => $request->filled('header') ? '1' : '0',
                    'footer' => $request->filled('footer') ? '1' : '0',
                ]);

                // Handle category_ids and tag_ids if they are arrays
                if ($request->has('category_ids') && is_array($request->category_ids)) {
                    $post->category_ids = implode(', ', $request->category_ids);
                } else {
                    $post->category_ids = $request->category_ids;
                }

                if ($request->has('tag_ids') && is_array($request->tag_ids)) {
                    $post->tag_ids = implode(', ', $request->tag_ids);
                } else {
                    $post->tag_ids = $request->tag_ids;
                }

                $post->save();
                DB::commit();

                // Return JSON response for AJAX requests
                if ($request->expectsJson() || $request->ajax()) {
                    return response()->json([
                        'status' => true,
                        'message' => 'Post created successfully.'
                    ]);
                }

                return Redirect::route('module.index', ['module' => $module])
                    ->with('success', 'Post created successfully');
            } catch (\Exception $e) {
                DB::rollBack();
                Log::error("Add Post Error [$module]: " . $e->getMessage());

                // Return JSON response for AJAX requests
                if ($request->expectsJson() || $request->ajax()) {
                    return response()->json([
                        'status' => false,
                        'message' => 'Error creating post.'
                    ]);
                }

                return Redirect::back()->with('error', 'Failed to create post')->withInput();
            }
        }

        return view("{$config['viewPrefix']}.add", compact('page_title', 'breadcrumbs', 'module'));
    }



    /**
     * Show the form for editing a post or update it.
     */
    public function edit(Request $request, $module, $uuid)
    {

        $config = $this->getModuleConfig($module);
        $post = Post::where('uuid', $uuid)
            ->where('post_type', $config['module_type'])
            ->firstOrFail();
 
        $page_title = "Edit {$config['title']}";
        $breadcrumbs = [
            ['title' => $config['title'], 'url' => route('module.index', ['module' => $module])],
            ['title' => 'Edit', 'url' => '']
        ];

        if ($request->isMethod('post')) {
            // Validation rules
            $validator = Validator::make($request->all(), [
                'title' => "required|unique:posts,title,{$uuid},uuid,post_type,{$config['module_type']}",
                'slug' => "required|unique:posts,slug,{$uuid},uuid,post_type,{$config['module_type']}",
                'meta_title' => 'nullable|string|max:255',
                'meta_description' => 'nullable|string|max:1000',
                'meta_keyword' => 'nullable|array|min:1',
                'meta_keyword.*' => 'nullable|string',
                'thumbnail' => 'nullable|string',
                'short_description' => 'nullable|string',
                'details' => 'nullable|string',
                'category_ids' => 'nullable|array',
                'tag_ids' => 'nullable|array',
                'status' => 'nullable|boolean',
                'home' => 'nullable|boolean',
                'header' => 'nullable|boolean',
                'footer' => 'nullable|boolean',
            ]);

            // If validation fails
            if ($validator->fails()) {
                return $request->expectsJson() || $request->ajax()
                    ? response()->json(['status' => 'error', 'errors' => $validator->errors()], 422)
                    : Redirect::back()->withErrors($validator)->withInput();
            }

            try {
                DB::beginTransaction();

                // Updating the post with the new values
                $post->fill([
                    'title' => $request->title,
                    'slug' => $request->slug,
                    'thumbnail' => $request->thumbnail,
                    'meta_title' => $request->meta_title,
                    'meta_description' => $request->meta_description,
                    'meta_keyword' => $request->has('meta_keyword') ? json_encode($request->meta_keyword) : null,
                    'short_description' => $request->short_description,
                    'details' => $request->details,
                    'updated_by' => auth()->user()->id,
                    'status' => $request->filled('status') ? '1' : '0',
                    'home' => $request->filled('home') ? '1' : '0',
                    'header' => $request->filled('header') ? '1' : '0',
                    'footer' => $request->filled('footer') ? '1' : '0',
                ]);

                // Handle category_ids and tag_ids if they are arrays
                if ($request->has('category_ids') && is_array($request->category_ids)) {
                    $post->category_ids = implode(', ', $request->category_ids);
                } else {
                    $post->category_ids = $request->category_ids;
                }

                if ($request->has('tag_ids') && is_array($request->tag_ids)) {
                    $post->tag_ids = implode(', ', $request->tag_ids);
                } else {
                    $post->tag_ids = $request->tag_ids;
                }

                $post->save();
                DB::commit();

                // If request expects JSON (AJAX)
                if ($request->expectsJson() || $request->ajax()) {
                    return response()->json([
                        'status' => true,
                        'message' => 'Post updated successfully.'
                    ]);
                }

                return Redirect::route('module.index', ['module' => $module])
                    ->with('success', 'Post updated successfully');
            } catch (\Exception $e) {
                DB::rollBack();
                Log::error("Edit Post Error [$module]: " . $e->getMessage());

                // If request expects JSON (AJAX)
                if ($request->expectsJson() || $request->ajax()) {
                    return response()->json([
                        'status' => false,
                        'message' => 'Error updating post.'
                    ]);
                }

                return Redirect::back()->with('error', 'Failed to update post')->withInput();
            }
        }

        return view("{$config['viewPrefix']}.edit", compact('post', 'page_title', 'breadcrumbs', 'module'));
    }



    /**
     * Update a specific column of a blog post.
     */
    public function ajaxUpdate(Request $request,  $module, $uuid)
    {
        $config = $this->getModuleConfig($module);
        // Validate the request
        $validator = Validator::make($request->all(), [
            'data_column' => 'required|string',
            'data_value' => 'required'
        ]);

        // Check if validation fails
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }
        try {
            DB::beginTransaction();

            $post = Post::where('uuid', $uuid)->where('post_type', $config['module_type'])->firstOrFail();
            if (!in_array($request->data_column, $post->getFillable())) {
                throw new \Exception('Invalid column name');
            }
            // After validation
            $dataValue = $request->input('data_value');
            if (is_array($dataValue)) {
                $dataValue = $dataValue ? json_encode($dataValue) : null;
            }

            // Then apply to model
            $post->{$request->data_column} = $dataValue;
            $post->updated_by = auth()->user()->id;
            $post->updated_at = now();
            $updated = $post->save();

            if ($updated) {
                DB::commit();
                return response()->json([
                    'status' => true,
                    'message' => 'Post updated successfully'
                ]);
            } else {
                DB::rollBack();
                return response()->json([
                    'status' => false,
                    'message' => 'No changes made to post'
                ], 400);
            }
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Update Post Error: ' . $e->getMessage(), ['uuid' => $uuid, 'column' => $request->column_title]);
            return response()->json([
                'status' => false,
                'message' => 'Failed to update post. Please try again.'
            ], 500);
        }
    }


    /**
     * Delete a post (soft delete).
     */
    public function delete(Request $request, $module, $uuid)
    {
        $config = $this->getModuleConfig($module);
        try {
            DB::beginTransaction();
            $post = Post::where('uuid', $uuid)->where('post_type', $config['module_type'])->firstOrFail();
            $post->delete();
            DB::commit();
            return response()->json([
                'status' => true,
                'message' => 'Post moved to recycle bin'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Delete Post Error [$module]: " . $e->getMessage());
            return response()->json([
                'status' => false,
                'message' => 'Failed to delete post'
            ], 500);
        }
    }

    /**
     * Update post status or flags.
     */
    public function updateStatus(Request $request, $module)
    {
        $request->validate([
            'id' => 'required',
            'data_column' => 'required|in:status,home,header,footer',
            'mode' => 'required|in:true,false'
        ]);

        $config = $this->getModuleConfig($module);
        try {
            DB::beginTransaction();
            $post = Post::where('uuid', $request->id)->where('post_type', $config['module_type'])->firstOrFail();
            $post->{$request->data_column} = $request->mode === 'true' ? '1' : '0';
            $post->save();
            DB::commit();
            return response()->json([
                'status' => true,
                'message' => ucfirst($request->data_column) . ' updated successfully'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Update Status Error [$module]: " . $e->getMessage());
            return response()->json([
                'status' => false,
                'message' => 'Failed to update ' . $request->data_column
            ], 500);
        }
    }
}
