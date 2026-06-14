<?php

namespace App\Http\Controllers\frontend;

use App\Models\Post;
use App\Models\Doctor;
use App\Models\Slider;
use App\Models\Category;
use App\Models\Location;
use Illuminate\Http\Request;
use App\Models\DoctorEnquiry;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Validator;

class HomePageController extends Controller
{
    public function index()
    {
        $HomeDoctor = getPostData('doctor-category')->where(['home' => '1'])->with([
            'categoryDoctors' => function ($query) {
                $query->with([
                    'location' => function ($query2) {
                        $query2->select('id', 'title', 'slug', 'home', 'header', 'footer', 'thumbnail', 'meta_title', 'meta_description', 'meta_keyword', 'details', 'short_description');
                    }
                ])->select('*');
            }
        ])->select('id', 'title', 'slug', 'home', 'header', 'footer', 'thumbnail', 'meta_title', 'meta_description', 'meta_keyword', 'details', 'short_description')
            ->take(6)->get();

        $TopLocation = getPostData('doctor-category')->where(['home' => '1'])
            ->with([
                'locationDoctors' => function ($query) {
                    $query->where('status', '1')->select('location_id', 'status');
                }
            ]) // This will count the related doctors for each location
            ->select('id', 'title', 'slug', 'home', 'header', 'footer', 'thumbnail', 'meta_title', 'meta_description', 'meta_keyword', 'details', 'short_description')
            ->take(6)
            ->get();
        $slider = Slider::orderBy('position', 'DESC')->get();
        $categories = getPostData('doctor-category')->take(6)->get();
        $locations = getPostData('location')->get();
        $posts = getPostData('blog')
            ->orderBy('id', 'DESC')
            ->take(3)->get();

        //   return  $posts;
        return view('frontend.index', compact('categories', 'locations', 'HomeDoctor', 'TopLocation', 'slider', 'posts'));
    }
    public function getDetails($slug)
    {
        $doctor = Doctor::with([
            'category' => function ($query) {
                $query->select('id', 'title', 'slug');
            },
            'location' => function ($query) {
                $query->select('id', 'title', 'slug');
            }
        ])
            ->where('status', '1')
            ->where('slug', $slug)
            ->first();
        $categories = getPostData('doctor-category')->get();
        $locations = getPostData('location')->get();

        // return $doctor;
        return view('frontend.doctor-details', compact('categories', 'locations', 'doctor'));
    }

    // public function getCategoryData($slug)
    // {
    //     $category = getPostData('doctor-category')->where('slug', $slug)->first();
    //     $doctors = Doctor::with(['category', 'location'])
    //         ->where('status', '1')
    //         ->where('category_id', $category->id)
    //         ->paginate(1);
    //     $categories = getPostData('doctor-category')->get();
    //     $locations = getPostData('location')->get();
    //     return view('frontend.category', compact('categories', 'category', 'locations', 'doctors'));
    // }

    public function doctors(Request $request)
    {
        $location = $request->get('location');
        $doctorId = $request->get('speciality');

        $query = Doctor::where('status', '1')
            ->when($location, function ($q) use ($location) {
                $q->where('city', 'LIKE', "%{$location}%");
            })
            ->when($doctorId, function ($q) use ($doctorId) {
                $q->where('id', 'LIKE', "%{$doctorId}%");
            })
            ->with([
                'category:id,title,slug',
                'location:id,title,slug'
            ])
            ->select(
                'title',
                'slug',
                'hospital_name',
                'category_id',
                'location_id',
                'map',
                'experience',
                'amount',
                'website',
                'phone',
                'email',
                'address',
                'city',
                'state',
                'pincode',
                'included',
                'excluded',
                'images'
            )
            ->orderBy('id', 'desc');



        if ($request->ajax()) {
            if ($request->filled('categories') || $request->filled('locations')) {
                $query->where(function ($subQuery) use ($request) {
                    if ($request->filled('categories')) {
                        $categoryIds = array_filter(explode(',', $request->input('categories')));
                        $subQuery->whereIn('category_id', $categoryIds);
                    }

                    if ($request->filled('locations')) {
                        $locationIds = array_filter(explode(',', $request->input('locations')));
                        $subQuery->whereIn('location_id', $locationIds);
                    }
                });
            }


            $doctors = $query->paginate(6);
            // return $doctors;
            $html = view('frontend.component.__doctor-list', ['doctors' => $doctors])->render();


            return response()->json([
                'status' => 'success',
                'html' => $html,
                'totleCount' => $doctors->total()
            ]);
        }

        $locations = getPostData('location')->select('id', 'title', 'slug')->get();
        $categories = getPostData('doctor-category')->select('id', 'title', 'slug')->get();
        $specialities = getPostData('speciality')->select('id', 'title', 'slug')->get();

        return view('frontend.doctors', compact('locations', 'categories', 'specialities'));
    }


    public function doctordetails($category, $slug)
    {
        return view('frontend.details');
    }
    public function aboutUs()
    {
        return view('frontend.about-us');
    }
    public function whyDoctorGolive()
    {
        return view('frontend.why-doctor-golive');
    }
    public function cantactUs()
    {
        return view('frontend.contact-us');
    }

    public function getBlogData($slug)
    {

        $posts = Post::where('status', '1')
            ->where('slug', $slug)
            ->first();
        $posts->update(['views' => $posts->views + 1]);
        $categories = getPostData('doctor-category')->get();
        $locations = getPostData('location')->get();

        return view('frontend.post-view', compact('categories', 'locations', 'posts'));
    }

    public function thanks($uuid)
    {
        $enquiry = DoctorEnquiry::where('uuid', $uuid)
            ->first();

        return view('frontend.thanks', compact('enquiry'));
    }

    public function enquiry(Request $request)
    {

        if ($request->isMethod('post')) {

            // Validate the request data
            $validator = Validator::make($request->all(), [
                'name' => 'required',
                'email' => 'required',
                'phone' => 'required',
                'ticket_type' => 'required',
                'adult' => 'required',
                'child' => 'required',
                'check_in' => 'required|date_format:d-m-Y',
                'message' => 'nullable',

            ]);

            if ($validator->fails()) {
                // return redirect()->back()->withErrors($validator)->withInput();
                return dd($validator);
            }

            DB::beginTransaction();

            try {
                // Get the full URL of the form page
                $formPageUrl = $request->fullUrl();
                $previousUrl = url()->previous();
                $checkInDate = Carbon::createFromFormat('d-m-Y', $request->check_in)->format('Y-m-d');

                $locationData = [
                    'name' => $request->name,
                    'email' => $request->email,
                    'phone' => $request->phone,
                    'ticket_type' => $request->ticket_type,
                    'adult' => $request->adult,
                    'child' => $request->child,
                    'check_in' => $checkInDate,
                    'page_url' => $previousUrl,
                    'message' => $request->message,

                ];


                // Insert or update the location record
                $response = DoctorEnquiry::updateOrCreate($locationData);
                //  return $locationData;
                DB::commit();

                return redirect(route('thanks', $response->uuid))->with('success', 'Location details added/updated successfully.');
            } catch (\Exception $e) {
                DB::rollback();
                return $e->getMessage();
                return redirect()->back()->withErrors($e->getMessage());
            }
        }
        return view('admin.pages.locations.add');
    }


    // public function getLocations(Request $request)
    // {
    //     $query = $request->input('q');

    //     $data = Doctor::query()
    //         ->when($query, function ($q) use ($query) {
    //             $q->where('city', 'LIKE', "%{$query}%")
    //                 ->orWhere('state', 'LIKE', "%{$query}%");
    //         })
    //         ->groupBy('city', 'state')
    //         ->take(10)
    //         ->get(['city', 'state'])
    //         ->map(function ($item) {
    //             return [
    //                 'id' => $item->city,
    //                 'text' => $item->city . ', ' . $item->state
    //             ];
    //         });

    //     return response()->json(['results' => $data]);
    // }
    // public function getLocalities(Request $request)
    // {
    //     $query = $request->input('q', '');
    //     $city = $request->get('location');
    //     $page = $request->input('page', 1);
    //     $perPage = 10;

    //     $localities = Doctor::with('speciality')
    //         ->when($city, function ($q) use ($city) {
    //             $q->where('city', $city);
    //         })
    //         ->when($query, function ($q) use ($query) {
    //             $q->where('address', 'LIKE', "%{$query}%");
    //         })
    //         ->skip(($page - 1) * $perPage)
    //         ->take($perPage)
    //         ->get(['id', 'title', 'address', 'category_id'])
    //         ->map(function ($item) {

    //             return [
    //                 'id' => $item->id,
    //                 'text' => $item->title . '- (' . $item->speciality->title . ')' ?? ''
    //             ];
    //         });

    //     return response()->json([
    //         'results' => $localities,
    //     ]);
    // }

    // Helper method to get all locations data without pagination
    private function getAllLocations()
    {
        return Cache::remember('all_locations', now()->addMinutes(60), function () {
            return Doctor::query()
                ->groupBy('city', 'state')
                ->get(['city', 'state'])
                ->map(function ($item) {
                    return [
                        'id' => $item->city,
                        'text' => '<b>'.$item->city . '</b><br>' . $item->state
                    ];
                })->toArray();
        });
    }

    // Helper method to get all localities data
    private function getAllLocalities()
    {
        return Cache::remember('all_localities', now()->addMinutes(60), function () {
            return Doctor::with('speciality')
                ->get(['id', 'title', 'address', 'city', 'category_id'])
                ->map(function ($item) {
                    return [
                        'id' => $item->id,
                        'title' => $item->title,
                        'address' => $item->address,
                        'city' => $item->city,
                        'speciality' => $item->speciality->title ?? 'N/A',
                        'text' => $item->speciality->title ?? 'N/A'
                    ];
                })->toArray();
        });
    }

    public function getLocations(Request $request)
    {
        $query = strtolower($request->input('q', ''));
        $page = $request->input('page', 1);
        $perPage = 10;

        $locations = $this->getAllLocations();

        // Filter locations in-memory
        if ($query) {
            $locations = array_filter($locations, function ($item) use ($query) {
                return stripos($item['text'], $query) !== false;
            });
            $locations = array_values($locations); // Reindex array
        }

        // Paginate results
        $total = count($locations);
        $results = array_slice($locations, ($page - 1) * $perPage, $perPage);

        return response()->json([
            'results' => $results,
            'pagination' => [
                'more' => ($page * $perPage) < $total
            ]
        ]);
    }

    public function getLocalities(Request $request)
    {
        $query = strtolower($request->input('q', ''));
        $city = $request->get('location', '');
        $page = $request->input('page', 1);
        $perPage = 10;

        $localities = $this->getAllLocalities();

        // Filter localities in-memory
        $filtered = array_filter($localities, function ($item) use ($query, $city) {
            $matchesQuery = !$query || stripos($item['address'], $query) !== false || stripos($item['text'], $query) !== false;
            $matchesCity = !$city || $item['city'] === $city;
            return $matchesQuery && $matchesCity;
        });

        // Paginate results
        $filtered = array_values($filtered); // Reindex array
        $total = count($filtered);
        $results = array_slice($filtered, ($page - 1) * $perPage, $perPage);

        return response()->json([
            'results' => $results,
            'pagination' => [
                'more' => ($page * $perPage) < $total
            ]
        ]);
    }
}
