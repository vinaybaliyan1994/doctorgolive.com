<?php

namespace App\Http\Controllers\admin;

use DataTables;
use App\Models\Faq;
use App\Models\Store;
use App\Models\Slider;
use App\Models\Category;
use App\Models\FaqCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\File;
class SliderController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('admin.pages.header-manage.manage-slider');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $slider = Slider::orderBy('id', 'DESC')->get();

        return view('admin.pages.header-manage.fetchSlider', ['slider' => $slider]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $path = 'images/slider/';
        $request->validate([
            'img.*' => 'required|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request->hasfile('img')) {
            $img = $request->file('img');


            foreach ($img as $image) {
                $name = rand(1000000, 999999999) . '.' . $image->extension();
                $image->move(public_path($path), $name);
                Slider::create([
                    'image' => $name,
                    'position' => '0',
                ]);
            }
        }

        return ('Slider uploaded successfully');
    }

    // updateIcon
    public function update(Request $request,$id)
    {
        try {
            if ($request->isMethod('put')) {
                // Validate input
                $validator = Validator::make($request->all(), [
                    'column_title'  => 'nullable|string',            // Add a string validation rule
                    'value'          => 'nullable|string',            // Add a string validation rule
                ]);

                // If validation fails, return error response
                if ($validator->fails()) {
                    return responseJson(false, 'Validation failed: ' . implode(', ', $validator->errors()->all()), '400', []);
                }

                // Begin database transaction
                DB::beginTransaction();

                // Prepare update data
                $updateData = [];
                if ($request->has('column_title') && $request->has('value')) {
                    $updateData[$request->column_title] = $request->value;
                }

                // Perform update operation
                $sliderUpdated = Slider::where('id',$id)->update($updateData);

                // If update was successful
                if ($sliderUpdated) {
                    DB::commit();
                    return responseJson(true, 'Slider updated successfully.', '200', []);
                } else {
                    DB::rollBack();
                    return responseJson(false, 'Slider update failed. No changes made.', '200', []);
                }
            }

            // In case the request is not a POST method
            return responseJson(false, 'Invalid request method.', '405', []);
        } catch (\Exception $e) {
            // Rollback if any exception occurs
            DB::rollBack();
            return responseJson(false, 'An error occurred: ' . $e->getMessage(), '500', []);
        }
    }



    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $req)
    {
        $path = 'images/slider/';
        $table = Slider::where('id', $req->id)->first();
        File::delete(public_path($path . '/' . $table->image));

        $table = Slider::where('id', $req->id);
        $table->delete();
        return ('Your imaginary Slider has been deleted');
    }


    // activeSlide
    public function activeSlide(Request $req)
    {

        if (Slider::query()->update(['position' => 0])) {
            $table = Slider::where('id', $req->id)->first();
            $table->position = '1';
            if ($table->update()) {
                return ('First Slide Activated');
            }
        }
    }
}
