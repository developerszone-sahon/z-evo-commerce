<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BannerCategory;
use App\Models\Banner;
use Toastr;
use Image;
use File;
class BannerController extends Controller
{
    function __construct()
    {
         $this->middleware('permission:banner-list|banner-create|banner-edit|banner-delete', ['only' => ['index','store']]);
         $this->middleware('permission:banner-create', ['only' => ['create','store']]);
         $this->middleware('permission:banner-edit', ['only' => ['edit','update']]);
         $this->middleware('permission:banner-delete', ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        $data = Banner::orderBy('id','DESC')->with('category')->get();
        return view('backEnd.banner.index',compact('data'));
    }
    public function create()
    {
        $categories = BannerCategory::orderBy('id','DESC')->select('id','name')->get();
        return view('backEnd.banner.create',compact('categories'));
    }
    public function store(Request $request)
    {
        $this->validate($request, [
            'link' => 'required',
            'title' => 'required',
            'status' => 'required',
        ]);
        
        // image with intervention 
        $image = $request->file('image');
        if ($image) {
            try {
                // Validate image
                $this->validate($request, [
                    'image' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048'
                ]);
                
                // Create directory if not exists
                $uploadPath = 'public/uploads/banner/';
                if (!file_exists($uploadPath)) {
                    mkdir($uploadPath, 0755, true);
                }
                
                $name = time() . '-' . $image->getClientOriginalName();
                $name = preg_replace('/[^a-zA-Z0-9\-\.]/', '', $name); // Remove special characters
                $name = preg_replace('/\.(jpg|jpeg|png|gif|webp)$/i', '.webp', $name);
                $name = strtolower($name);
                
                $imageUrl = $uploadPath . $name;
                
                // Check if GD extension is available
                if (!extension_loaded('gd')) {
                    throw new \Exception('GD Library extension is not available');
                }
                
                // Process image with error handling
                $img = Image::make($image->getRealPath());
                
                // Resize image if too large
                $maxWidth = 1920;
                $maxHeight = 1080;
                
                if ($img->width() > $maxWidth || $img->height() > $maxHeight) {
                    $img->resize($maxWidth, $maxHeight, function ($constraint) {
                        $constraint->aspectRatio();
                        $constraint->upsize();
                    });
                }
                
                // Save as WebP
                $img->encode('webp', 85);
                $img->save($imageUrl);
                
                $input = $request->all();
                $input['status'] = $request->status ? 1 : 0;
                $input['image'] = $imageUrl;
                Banner::create($input);
                Toastr::success('Success', 'Data insert successfully');
            } catch (\Exception $e) {
                Toastr::error('Error', 'Image processing failed: ' . $e->getMessage());
                return redirect()->back()->withInput();
            }
        } else {
            Toastr::error('Error', 'No image file provided');
            return redirect()->back()->withInput();
        }
        
        return redirect()->route('banners.index');
    }
    
    public function edit($id)
    {
        $edit_data = Banner::find($id);
        $categories = BannerCategory::select('id','name')->get();
        return view('backEnd.banner.edit',compact('edit_data','categories'));
    }
    
    public function update(Request $request)
    {
        $this->validate($request, [
            'link' => 'required',
            'title' => 'required',
        ]);
        $update_data = Banner::find($request->id);
        $input = $request->all();
        $image = $request->file('image');
        if($image){
           // image with intervention 
            $file = $request->file('image');
            $name = time().$file->getClientOriginalName();
            $uploadPath = 'public/uploads/banner/';
            $file->move($uploadPath,$name);
            $fileUrl =$uploadPath.$name;
            $input['image'] = $fileUrl;
            File::delete($update_data->image);
        }else{
            $input['image'] = $update_data->image;
        }

        $input['status'] = $request->status?1:0;
        $update_data->update($input);

        Toastr::success('Success','Data update successfully');
        return redirect()->route('banners.index');
    }
 
    public function inactive(Request $request)
    {
        $inactive = Banner::find($request->hidden_id);
        $inactive->status = 0;
        $inactive->save();
        Toastr::success('Success','Data inactive successfully');
        return redirect()->back();
    }
    public function active(Request $request)
    {
        $active = Banner::find($request->hidden_id);
        $active->status = 1;
        $active->save();
        Toastr::success('Success','Data active successfully');
        return redirect()->back();
    }
    public function destroy(Request $request)
    {
        $delete_data = Banner::find($request->hidden_id);
        $delete_data->delete();
        Toastr::success('Success','Data delete successfully');
        return redirect()->back();
    }
}
