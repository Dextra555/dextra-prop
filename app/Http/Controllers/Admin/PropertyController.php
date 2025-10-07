<?php
namespace App\Http\Controllers\Admin;

use Auth;
use App\Type;
use App\Location;
use App\City;
use App\Property;
use App\PropertyGallery;
use App\User;
use Illuminate\Http\Request;
use Session;
use Illuminate\Support\Str; 
use Carbon\Carbon;

class PropertyController extends MainAdminController
{
	  
    public function list(Request $request)
    { 
 
        if(Auth::User()->usertype!="Admin" AND Auth::User()->usertype!="Sub_Admin")
        {
            Session::flash('flash_message', trans('words.access_denied'));
            return redirect('dashboard');            
        }

        // Combined filters: search (s), type_id, location_id, user_id
        $query = Property::with(['types', 'users', 'city']);

        if ($request->filled('s')) {
            $keyword = $request->get('s');
            $query->where('title', 'LIKE', "%{$keyword}%");
        }
        if ($request->filled('type_id')) {
            $query->where('type_id', $request->get('type_id'));
        }
        if ($request->filled('location_id')) {
            $query->where('location_id', $request->get('location_id'));
        }
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->get('user_id'));
        }
        if ($request->filled('city_id')) {
            $query->where('city_id', $request->get('city_id'));
        }

        $list = $query->orderBy('id','DESC')->paginate(12);
        $list->appends($request->all())->links();

        $page_title=trans('words.property_text');

        $type_list = Type::orderBy('type_name')->get();

        $location_list = Location::orderBy('name')->get();
        $cities = [];
        if ($request->filled('location_id')) {
            $cities = City::where('location_id', $request->get('location_id'))->orderBy('name')->get();
        }
        
        // For user filter
        $users = User::orderBy('name')->get();
          
        return view('admin.pages.property.list',compact('page_title','list','type_list','location_list','users','cities'));
    }

    public function add()    
    {     
          if(Auth::User()->usertype!="Admin" AND Auth::User()->usertype!="Sub_Admin")
            {
                Session::flash('flash_message', trans('words.access_denied'));
                return redirect('dashboard');                
             }  

          $page_title=trans('words.add_property');

          $type_list = Type::orderBy('type_name')->get();

          $location_list = Location::orderBy('name')->get();
          
          $users = User::orderBy('name')->get();
           
          return view('admin.pages.property.addedit',compact('page_title','type_list','location_list','users'));
        
    }

    public function edit($post_id)    
    {     
          if(Auth::User()->usertype!="Admin" AND Auth::User()->usertype!="Sub_Admin")
            {
                Session::flash('flash_message', trans('words.access_denied'));
                return redirect('dashboard');                
             }  

          $page_title=trans('words.edit_property');

          $info = Property::findOrFail($post_id);

          $gallery_images = PropertyGallery::where('post_id',$info->id)->orderBy('id')->get();

          $type_list = Type::orderBy('type_name')->get();  
          
          $location_list = Location::orderBy('name')->get();
         
          $users = User::orderBy('name')->get();
        
          return view('admin.pages.property.addedit',compact('page_title','info','type_list','location_list','gallery_images','users'));
        
    }

    public function reviewModal($id, Request $request)
    {
        if(Auth::User()->usertype!="Admin" AND Auth::User()->usertype!="Sub_Admin")
        {
            return response()->json(['status' => 0, 'message' => trans('words.access_denied')]);
        }
        $property = Property::with(['types','users','locations'])->findOrFail($id);
        $gallery_images = PropertyGallery::where('post_id',$property->id)->orderBy('id')->get();
        // Return partial HTML for modal
        $html = view('admin.pages.property.review_modal', compact('property','gallery_images'))->render();
        return response()->json(['status' => 1, 'html' => $html]);
    }

    public function addnew(Request $request)
    {  
       
       $data =  \Request::except(array('_token')) ;
       $inputs = $request->all();

       if(!empty($inputs['id'])){
         $rule=array(
            'user_id' => 'required|exists:users,id',
            'type' => 'required',
            'title' => 'required',
            'location' => 'required',
            'city_id' => 'nullable|exists:city,id',
            'area' => 'nullable|string',
            'property_expired_on' => 'nullable|date',
            // new brochure file upload (optional on edit)
            'brochure_file' => 'nullable|file|mimes:pdf|max:10240'
            );
        }else
            {
                $rule=array(
                    'user_id' => 'required|exists:users,id',
                    'type' => 'required',
                    'title' => 'required',
                    'location' => 'required',
                    'city_id' => 'nullable|exists:city,id',
                    'area' => 'nullable|string',
                    'property_expired_on' => 'nullable|date',
                    // brochure file upload (optional on create)
                    'brochure_file' => 'nullable|file|mimes:pdf|max:10240',
                    'image' => 'required'                               
                );
            }

        $validator = \Validator::make($data,$rule);
 
        if ($validator->fails())
        {
                return redirect()->back()->withErrors($validator->messages());
        } 
        if(!empty($inputs['id'])){
           
           $data_obj = Property::findOrFail($inputs['id']);

        }else{

            $data_obj = new Property;
        } 

        $title_slug = Str::slug($inputs['title'], '-',null);
        
        // Assign property owner (required)
        $data_obj->user_id = $inputs['user_id'];
        $data_obj->type_id = $inputs['type']; 
        $data_obj->title = addslashes($inputs['title']);
        $data_obj->slug = $title_slug;
        $data_obj->description = addslashes($inputs['description']);
        $data_obj->phone = $inputs['phone']; 
        $data_obj->location_id = $inputs['location'];
        $data_obj->address = $inputs['address']; 
        $data_obj->city_id = $inputs['city_id'] ?? null;
        $data_obj->latitude = $inputs['latitude']; 
        $data_obj->longitude = $inputs['longitude']; 
        $data_obj->purpose = $inputs['purpose']; 
        $data_obj->bedrooms = $inputs['bedrooms']; 
        $data_obj->bathrooms = $inputs['bathrooms']; 
        $data_obj->area = $inputs['area']; 
        $data_obj->units = $inputs['units'];
        $data_obj->property_expired_on = $inputs['property_expired_on'];
        $data_obj->furnishing = $inputs['furnishing']; 
        $data_obj->amenities = addslashes($inputs['amenities']);
        $data_obj->price = $inputs['price']; 
        $data_obj->verified = $inputs['verified']; 
        
        $data_obj->image = $inputs['image'];  
        $data_obj->floor_plan_image = $inputs['floor_plan_image'];
         // Handle brochure PDF upload (keep existing on edit if no new file)
        if ($request->hasFile('brochure_file')) {
            try {
                $file = $request->file('brochure_file');
                $ext = strtolower($file->getClientOriginalExtension());
                $filename = time().'_'.Str::random(8).'.'.$ext;
                $destPath = public_path('upload/brochures');
                if (!file_exists($destPath)) {
                    @mkdir($destPath, 0755, true);
                }
                $file->move($destPath, $filename);
                // Delete old brochure if editing
                if (!empty($data_obj->brochure)) {
                    $oldPath = public_path($data_obj->brochure);
                    if (file_exists($oldPath)) {
                        @unlink($oldPath);
                    }
                }
                $data_obj->brochure = 'upload/brochures/'.$filename;
            } catch (\Throwable $e) {
                \Log::error('Brochure upload error: '.$e->getMessage());
            }
        }

        // Save YouTube link if provided
        $data_obj->youtube_link = isset($inputs['youtube_link']) ? $inputs['youtube_link'] : null;
        
        $data_obj->status = $inputs['status'];

        if (!empty($inputs['property_expired_on'])) {
            $expirationDate = Carbon::parse($inputs['property_expired_on']);
            if ($expirationDate->isPast()) {
                $data_obj->status = 0; // Set status to inactive
            }
        }

        // Auto-approve when created/updated from Admin panel
        $data_obj->approval_status = 'approved';
        $data_obj->rejection_reason = null;
        $data_obj->approved_at = now();
        
        $data_obj->save();
        
        
            //News Gallery Image
           $gallery_count = isset($inputs['image_gallery']) ? count($inputs['image_gallery']) : 0;
 
            if(!empty($inputs['id']))
            {
               $property_id= $inputs['id'];
            }
            else
            {
                $property_id= $data_obj->id; 
            }

            for($gallery_img=0; $gallery_img<$gallery_count; $gallery_img++)
            {  
                $gallery_obj = new PropertyGallery;
 
                if($inputs['image_gallery'][$gallery_img]!='')
                {
                    $gallery_obj->post_id = $property_id; 
                    $gallery_obj->image = $inputs['image_gallery'][$gallery_img];       
    
                    $gallery_obj->save();
                }
                
            }
         
 
        if(!empty($inputs['id'])){

            Session::flash('flash_message', trans('words.successfully_updated'));
            return \Redirect::back();

        }else{

            Session::flash('flash_message', trans('words.added'));
            return \Redirect::back();
        }  
    }

    public function approve($id, Request $request)
    {
        if(Auth::User()->usertype!="Admin" && Auth::User()->usertype!="Sub_Admin"){
            return response()->json(['status' => 0, 'message' => trans('words.access_denied')]);
        }

        // If coming from review page, allow setting expiry date (required and must be today or later)
        if ($request->has('property_expired_on')) {
            $request->validate([
                'property_expired_on' => 'required|date|after_or_equal:today',
            ]);
        }

        $property = Property::with('users')->findOrFail($id);

        if ($request->has('property_expired_on')) {
            $property->property_expired_on = $request->input('property_expired_on');
        }
        $property->approval_status = 'approved';
        $property->rejection_reason = null;
        $property->approved_at = now();
        $property->status = 1; // make active
        $property->save();

        // Email notify
        try {
            $to_name = $property->users->name ?? '';
            $to_email = $property->users->email ?? '';
            $subject = $property->title.' - Property Approved';
            $data = [
                'user_name' => $to_name,
                'property_title' => $property->title,
                'property_url' => url('properties/'.$property->slug.'/'.$property->id),
                'property_image' => $property->image ? url('/'.$property->image) : null,
            ];
            \Mail::send('emails.property_approved', $data, function ($message) use ($subject, $to_name, $to_email) {
                $message->from(getenv('MAIL_FROM_ADDRESS'), getcong('site_name'));
                $message->to($to_email, $to_name)->subject($subject);
            });
        } catch (\Throwable $e) {
            \Log::info($e->getMessage());
        }

        // If request expects JSON (AJAX), keep JSON. Otherwise redirect back to list with flash.
        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['status' => 1]);
        }
        Session::flash('flash_message', trans('words.successfully_updated'));
        return redirect('admin/property');
    }

    public function reject($id, Request $request)
    {
        if(Auth::User()->usertype!="Admin" && Auth::User()->usertype!="Sub_Admin"){
            return response()->json(['status' => 0, 'message' => trans('words.access_denied')]);
        }

        $request->validate([
            'reason' => 'required|string|max:2000',
        ]);

        $property = Property::with('users')->findOrFail($id);
        $property->approval_status = 'rejected';
        $property->rejection_reason = $request->input('reason');
        $property->approved_at = null;
        $property->status = 0; // keep inactive
        $property->save();

        // Email notify
        try {
            $to_name = $property->users->name ?? '';
            $to_email = $property->users->email ?? '';
            $subject = $property->title.' - Property Rejected';
            $data = [
                'user_name' => $to_name,
                'property_title' => $property->title,
                'reason' => $property->rejection_reason,
                'property_image' => $property->image ? url('/'.$property->image) : null,
            ];
            \Mail::send('emails.property_rejected', $data, function ($message) use ($subject, $to_name, $to_email) {
                $message->from(getenv('MAIL_FROM_ADDRESS'), getcong('site_name'));
                $message->to($to_email, $to_name)->subject($subject);
            });
        } catch (\Throwable $e) {
            \Log::info($e->getMessage());
        }

        return response()->json(['status' => 1]);
    }
  
}
