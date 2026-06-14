<?php

use Carbon\Carbon;
use App\Models\Post;
use App\Models\Role;
use App\Models\User;
use App\Models\Doctor;
use App\Models\Module;
use App\Models\Category;
use App\Models\Location;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

if (!function_exists('pr')) {
    function pr($val)
    {
        return '<pre>' . print_r($val, true) . '</pre>';
    }
}

if (!function_exists('errror')) {
    function errror($val)
    {
        return '<pre>' . print_r($val, true) . '</pre>';
    }
}

if (!function_exists('role')) {
    function role($value)
    {
        // return auth()->user()->hasRole($value);
    }
}

if (!function_exists('getUser')) {
    function getUser($id)
    {
        return User::where('id',$id)->first();
    }
}
if (!function_exists('user')) {
    function user()
    {
        return User::find(auth()->user()->id);
    }
}

if (!function_exists('getSystemRoles')) {
    function getSystemRoles($role = null)
    {
        $data = Role::when($role, function ($data) use ($role) {
            if ($role) {
                $data->where('id', '=', $role);
            }
        })->get();
        return $data;
    }
}

if (!function_exists('getRole')) {
    function getRole($role = null)
    {
        $data = Role::when($role, function ($data) use ($role) {
            if ($role) {
                $data->where('id', '=', $role);
            }
        })->first();
        return $data;
    }
}

if (!function_exists('getExceptRole')) {
    function getExceptRole($role = null)
    {
        $data = Role::when($role, function ($data) use ($role) {
            if ($role) {
                $data->whereNotIn('id', $role);
            }
        })->get();
        return $data;
    }
}

if (!function_exists('dateFormat')) {
    function dateFormat($value)
    {
        return Carbon::parse($value)->format('d-m-Y');
    }
}

if (!function_exists('dateTimeFormat')) {
    function dateTimeFormat($value)
    {
        return Carbon::parse($value)->format('d-m-Y H:i:s');
    }
}

if (!function_exists('todayDate')) {
    function todayDate($format = null)
    {
        $format = $format ? $format : 'Y-m-d H:i:s';
        return Carbon::today()->format($format);
    }
}

if (!function_exists('tomorrow')) {
    function tomorrow($format = null)
    {
        $format = $format ? $format : 'Y-m-d H:i:s';
        return Carbon::tomorrow()->format($format);
    }
}

if (!function_exists('yesterday')) {
    function yesterday($format = null)
    {
        $format = $format ? $format : 'Y-m-d H:i:s';
        return Carbon::yesterday()->format($format);
    }
}

if (!function_exists('messageFlash')) {
    function messageFlash($status, $message = null)
    {
        return redirect()->back()->with([$status => $message]);
    }
}

if (!function_exists('responseJson')) {
    function responseJson($status = null, $message = null, $code = null)
    {
        return response()->json([
            'status' => $status,
            'message' => $message,
            "code" => $code,
        ]);
    }
}

if (!function_exists('modulesList')) {
    function modulesList()
    {
        return [
            ['id' => 1, 'slug' => 'roles'],
            ['id' => 2, 'slug' => 'users'],
            ['id' => 3, 'slug' => 'profiles'],
            ['id' => 4, 'slug' => 'settings'],
            ['id' => 5, 'slug' => 'dashboard'],
            ['id' => 6, 'slug' => 'doctors'],
            ['id' => 7, 'slug' => 'doctor-categories'],
            ['id' => 8, 'slug' => 'locations'],
            ['id' => 9, 'slug' => 'menus'],
            ['id' => 10, 'slug' => 'blogs'],
            ['id' => 11, 'slug' => 'blog-categories'],
            ['id' => 12, 'slug' => 'blog-tags'],
            ['id' => 13, 'slug' => 'galleries'],
            ['id' => 14, 'slug' => 'media'],
            ['id' => 15, 'slug' => 'sliders'],
            ['id' => 16, 'slug' => 'enquiries'],
            ['id' => 17, 'slug' => 'pages'],
            ['id' => 18, 'slug' => 'reusable-components'],
            ['id' => 19, 'slug' => 'modules'],
            ['id' => 20, 'slug' => 'doctor-sections'],  
        ];
    }
}

if (!function_exists('runTimeSelection')) {
    function runTimeSelection($myId, $matchId)
    {
        return $myId == $matchId ? 'selected' : '';
    }
}

if (!function_exists('runTimeChecked')) {
    function runTimeChecked($myId, $matchId)
    {
        return $myId == $matchId ? 'checked' : '';
    }
}

if (!function_exists('categories')) {
    function categories($number = null, $type = null)
    {
        $categories = Post::where(['post_type' => 'doctor-category', 'status' => '1']);
        if (!empty($type)) {
            $categories->where($type, '1');
        }
        if (!empty($number)) {
            $categories->take($number);
        }
        return $categories->get() ?? [];
    }
}

if (!function_exists('doctorsNew')) {
    function doctorsNew($number = null)
    {
        $doctors = Doctor::where('status', '1')->orderBy('id', 'desc');
        if (!empty($number)) {
            $doctors->take($number);
        }
        return $doctors->get() ?? [];
    }
}

if (!function_exists('locations')) {
    function locations($number = null, $type = null)
    {
        $locations = Post::where(['post_type' => 'location', 'status' => '1']);
        if (!empty($type)) {
            $locations->where($type, '1');
        }
        if (!empty($number)) {
            $locations->take($number);
        }
        return $locations->get() ?? [];
    }
}
if (!function_exists('durations')) {
    function durations($number = null, $type = null)
    {
        $locations = Post::select('duration')->groupBy('duration')->where(['status' => '1']);

        return $locations->get() ?? [];
    }
}

if (!function_exists('doctorDetailsUrl')) {
    function doctorDetailsUrl($slug)
    {
        return url('doctor-details', $slug ?? '');
    }
}

if (!function_exists('categoryUrl')) {
    function categoryUrl($slug)
    {
        return url('category', $slug ?? '');
    }
}

if (!function_exists('locationUrl')) {
    function locationUrl($slug)
    {
        return url('destination', $slug ?? '');
    }
}

if (!function_exists('getPostData')) {
    function getPostData($type)
    {
        return Post::where(['post_type' => $type, 'status' => '1']);
    }
}

if (!function_exists('processNestedChildren')) {
    function processNestedChildren(array $items, $menuItemData)
    {
        return array_map(function ($item) use ($menuItemData) {
            $menuItem = $menuItemData[$item['id']] ?? null;
            $processedItem = [
                'id' => $item['id'],
                'title' => $menuItem ? $menuItem->title : 'Unknown',
                'name' => $menuItem ? $menuItem->name : null,
                'slug' => $menuItem ? $menuItem->slug : '#',
                'target' => $menuItem ? $menuItem->target : null,
                'type' => $menuItem ? $menuItem->type : null,
                'children' => [[]]
            ];
            foreach ($item as $key => $value) {
                if (!in_array($key, ['id', 'children', 'title', 'name', 'slug', 'target', 'type'])) {
                    $processedItem[$key] = $value;
                }
            }
            if (!empty($item['children'][0])) {
                $processedItem['children'][0] = processNestedChildren($item['children'][0], $menuItemData);
            }
            return $processedItem;
        }, $items);
    }
}

if (!function_exists('getModules')) {
    function getModules($getModules = null)
    {
        return Module::where(['is_active' => 1, 'parent_id' => null])->orderBy('id', 'desc')->withoutTrashed()->get();
    }
}
if (!function_exists('getModulesChild')) {
    function getModulesChild($parent_id = null)
    {
        return Module::where(['parent_id' => $parent_id, 'is_active' => 1])->orderBy('id', 'desc')->withoutTrashed()->get();
    }
}
if (! function_exists('mailSend')) {
    function mailSend($template, $dataArray, $subject)
    {
        return true;
        try {
            Mail::send(
                $template,
                $dataArray,
                function ($msg) use ($subject) {
                    $recipientEmail = ['info@travelsuttarakhand.com', 'office@travelsuttarakhand.com', 'travelsuttarakhand95@gmail.com']; // Single recipient email
                    $msg->from(env('MAIL_FROM_ADDRESS'), env('APP_NAME')); // Include a name for the sender
                    $msg->to($recipientEmail)
                        ->subject(env('APP_NAME') . '-' . $subject); // Professional subject line
                }
            );

            // Log success
            Log::info('Email sent successfully to ' . implode(',', ['munnapatel.be@gmail.com']));
            return true;
        } catch (\Exception $e) {
            // Log error
            Log::error('Error sending email: ' . $e->getMessage());
            return false;
        }
    }
}
