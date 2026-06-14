<?php

namespace App\Http\Controllers\Admin;

use App\Models\Module;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Validator;

class ModuleManagementController extends Controller
{
    public function index()
    {
        $modules = Module::withoutTrashed()->get();
        $page_title = 'Manage Modules';
        $breadcrumbs = [['title' => 'Manage Modules', 'url' => '']];
        return view('admin.pages.modules.index', compact('modules', 'page_title', 'breadcrumbs'));
    }

    public function create()
    {
        $page_title = 'Add Module';
        $breadcrumbs = [
            ['title' => 'Manage Modules', 'url' => route('modules.index')],
            ['title' => 'Add', 'url' => '']
        ];
        return view('admin.pages.modules.create', compact('page_title', 'breadcrumbs'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:modules,name',
            'module_type' => 'required',
            'view_prefix' => 'required|string',
            'title' => 'required|string',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator)->withInput();
        }

        try {
            Module::create([
                'name' => $request->name,
                'module_type' => $request->module_type,
                'view_prefix' => $request->view_prefix,
                'title' => $request->title,
                'is_active' => $request->filled('is_active') ? 1 : 0,
            ]);

            return Redirect::route('modules.index')->with('success', 'Module created successfully');
        } catch (\Exception $e) {
            Log::error('Module Creation Error: ' . $e->getMessage());
            return Redirect::back()->with('error', 'Failed to create module')->withInput();
        }
    }

    public function edit($id)
    {
        $module = Module::findOrFail($id);
        $page_title = 'Edit Module';
        $breadcrumbs = [
            ['title' => 'Manage Modules', 'url' => route('modules.index')],
            ['title' => 'Edit', 'url' => '']
        ];
        return view('admin.pages.modules.edit', compact('module', 'page_title', 'breadcrumbs'));
    }

    public function update(Request $request, $id)
    {
        $module = Module::where('id', $id)->where('is_editable', 1)->first();
        if (empty($module)) {
            return Redirect::back()->with('error', 'Not allowed to update module')->withInput();
        }
        $validator = Validator::make($request->all(), [
            'name' => "required|unique:modules,name,{$id}",
            'module_type' => "required",
            'view_prefix' => 'required|string',
            'title' => 'required|string',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator)->withInput();
        }

        try {
            $module->update([
                'name' => $request->name,
                'module_type' => $request->module_type,
                'view_prefix' => $request->view_prefix,
                'title' => $request->title,
                'is_active' => $request->filled('is_active') ? 1 : 0,
            ]);

            return Redirect::route('modules.index')->with('success', 'Module updated successfully');
        } catch (\Exception $e) {
            Log::error('Module Update Error: ' . $e->getMessage());
            return Redirect::back()->with('error', 'Failed to update module')->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            // Module::onlyTrashed()->find($id)->forceDelete(); permanent delete
            // Module::onlyTrashed()->find($id)->restore(); // restore
            // Module::onlyTrashed(); // get only trashed
            // Module::withTrashed(); // get all
            // Module::withoutTrashed(); // get all

            $module = Module::where('id', $id)->where('is_editable', 1)->first();
            if (empty($module)) {
                return Redirect::back()->with('error', 'Not allowed to delete module')->withInput();
            }
            $module->delete();
            return Redirect::route('modules.index')->with('success', 'Module deleted successfully');
        } catch (\Exception $e) {
            Log::error('Module Deletion Error: ' . $e->getMessage());
            return Redirect::back()->with('error', 'Failed to delete module');
        }
    }
}
