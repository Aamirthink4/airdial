<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\Menu;
use App\Models\Contact;
use App\Models\HomeSection;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;

class PageController extends Controller
{
    public function upload(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'upload' => 'required|image|mimes:jpeg,png,jpg,gif|max:5048',
        ]);

        if ($validator->fails()) {
            return 'Invalid image';
        }

        // Store the file in the public/images directory
        $file = $request->file('upload');
        $fileName = time() . '.' . $file->getClientOriginalExtension();
        $destinationPath = public_path('images');
        $file->move($destinationPath, $fileName);

        // Return the file URL for CKEditor
        $url = asset('images/' . $fileName);

        return $url;
    }
    public function index()
    {
        $pages = Page::all();
        return view('admin.pages.index', compact('pages'));
    }

    public function mainMenu()
    {
        $pages = Menu::all();
        return view('admin.menus.index', compact('pages'));
    }



    public function create()
    {
        $menus = Menu::where('sub_menu',1)->get();
        return view('admin.pages.create',compact('menus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:pages',
            'content' => 'required',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',

            'menu_id' => 'required|integer',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'top_image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'bottom_image1' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'bottom_image2' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        $data = [
            'title' => $request->title,
            'slug' => $request->slug,
            'content' => $request->content,
            'menu_id' => $request->menu_id,
            'meta_title' => $request->meta_title,
            'meta_description' => $request->meta_description,
            'active' => $request->has('active'),
        ];

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $data['image'] = $image->store('pages', 'public');
        }

        if ($request->hasFile('top_image')) {
            $top_image = $request->file('top_image');
            $data['top_image'] = $top_image->store('pages', 'public');
        }

        if ($request->hasFile('bottom_image1')) {
            $bottom_image1 = $request->file('bottom_image1');
            $data['bottom_image1'] = $bottom_image1->store('pages', 'public');
        }

        if ($request->hasFile('bottom_image2')) {
            $bottom_image2 = $request->file('bottom_image2');
            $data['bottom_image2'] = $bottom_image2->store('pages', 'public');
        }

        $page = new Page($data);
        $page->slug = $request->slug ?: Str::slug($request->title);
        $page->save();

        return redirect()->route('pages.index')->with('success', 'Page created successfully.');
    }

    public function edit(Page $page)
    {
        $menus = Menu::where('sub_menu',1)->get();
        return view('admin.pages.edit', compact('page','menus'));
    }

    public function update(Request $request, Page $page)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:pages,slug,' . $page->id,
            'content' => 'required',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            
            'menu_id' => 'required|integer',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'top_image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'bottom_image1' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'bottom_image2' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        
        $imagePath = $page->image;
        if ($request->hasFile('image')) {
            if ($page->image) {
                \Storage::disk('public')->delete($page->image);
            }
            $image = $request->file('image');
            $imagePath = $image->store('pages', 'public');
        }

        $topImagePath = $page->top_image;
        if ($request->hasFile('top_image')) {
            if ($page->top_image) {
                \Storage::disk('public')->delete($page->top_image);
            }
            $top_image = $request->file('top_image');
            $topImagePath = $top_image->store('pages', 'public');
        }

        $bottomImagePath1 = $page->bottom_image1;
        if ($request->hasFile('bottom_image1')) {
            if ($page->bottom_image1) {
                \Storage::disk('public')->delete($page->bottom_image1);
            }
            $bottom_image1 = $request->file('bottom_image1');
            $bottomImagePath1 = $bottom_image1->store('pages', 'public');
        }

        $bottomImagePath2 = $page->bottom_image2;
        if ($request->hasFile('bottom_image2')) {
            if ($page->bottom_image2) {
                \Storage::disk('public')->delete($page->bottom_image2);
            }
            $bottom_image2 = $request->file('bottom_image2');
            $bottomImagePath2 = $bottom_image2->store('pages', 'public');
        }

        $page->update([
            'title' => $request->title,
            'menu_id' => $request->menu_id,
            'slug' => $request->slug,
            'content' => $request->content,
            'meta_title' => $request->meta_title,
            'meta_description' => $request->meta_description,
            'image' => $imagePath,
            'top_image' => $topImagePath,
            'bottom_image1' => $bottomImagePath1,
            'bottom_image2' => $bottomImagePath2,
            'active' => $request->has('active'),
        ]);

        

        return redirect()->route('pages.index')->with('success', 'Sub Menu updated successfully.');
    }


    public function createMenu()
    {
        return view('admin.menus.create');
    }


    public function updateMenu(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:menus,slug,' . $id,
            'content' => 'nullable',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);
    
        // Preparing data for update
        $data = [
            'title' => $request->title,
            'slug' => $request->slug ?: Str::slug($request->title),
            'content' => $request->content,
            'sub_menu' => $request->sub_menu,
            'active' => $request->has('active'),
        ];
    
        // Handle Image Upload
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $data['image'] = $image->store('pages', 'public');
        }
    
        // Update Menu
        Menu::where('id', $id)->update($data);
    
        return redirect()->route('menus.index')->with('success', 'Menu updated successfully.');
    }
    

    public function storeMenu(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:pages',
            'content' => 'nullable',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',

        ]);

        $data = [
            'title' => $request->title,
            'slug' => $request->slug,
            'content' => $request->content,
            'sub_menu' => $request->sub_menu,
            'active' => $request->has('active'),

        ];


        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $data['image'] = $image->store('pages', 'public');
        }

        $page = new Menu($data);
        $page->slug = $request->slug ?: Str::slug($request->title);
        $page->save();

        return redirect()->route('menus.index')->with('success', 'Menu created successfully.');
    }


    public function contact()
    {
        $contacts = Contact::orderBy('id','desc')->get();
        return view('admin.pages.contact',compact('contacts'));
    }



    public function editMenu($id)
    {
        $page = Menu::where('id',$id)->first();
        return view('admin.menus.edit',compact('page'));
    }

    

    public function destroy(Page $page)
    {
        $page->delete();
        return redirect()->route('pages.index')->with('success', 'Page deleted successfully.');
    }

    
    public function deleteMenu($id)
    {
        Menu::where('id',$id)->delete();
        return redirect()->route('menus.index')->with('success', 'Menu deleted successfully.');
    }

    public function toggleActive(Page $page)
    {
        $page->active = !$page->active;
        $page->save();
        return redirect()->route('pages.index')->with('success', 'Page status updated successfully.');
    }


    public function MenuToggleActive($id)
    {
        $active = Menu::where('id',$id)->value('active');
        $active = $active==1 ? 0 : 1;
        Menu::where('id', $id)->update(['active'=>$active]);
        return redirect()->route('menus.index')->with('success', 'Menus status updated successfully.');
    }

    public function imageStore(Request $request)
    {
        if ($request->hasFile('upload')) {
            $file = $request->file('upload');
            $filename = $file->getClientOriginalName();
            $extension = $file->getClientOriginalExtension();
            $image_name = date('Y-m-d-H-i-s') . '-1-' . $filename;
            $file->move(public_path('uploads/ckeditor-image'), $image_name);
            $url = secure_asset('uploads/ckeditor-image/' . $image_name);
            $CKEditorFuncNum = $request->input('CKEditorFuncNum');
            $msg = 'Image uploaded successfully';
            $response = "<script>window.parent.CKEDITOR.tools.callFunction($CKEditorFuncNum, '$url', '$msg')</script>";
            @header('Content-type: text/html; charset=utf-8');
            echo $response;
        }
    }



     // Store Content (e.g., Slider, Custom Software, etc.)
     public function homeContent()
     {
        $contents = HomeSection::all()->groupBy('type'); // Group contents by type
         return view('admin.homepage_sections.home-management',compact('contents'));
     }

     public function homeContentStore(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|string', // e.g., 'slider', 'custom_software', etc.
            'heading' => 'required|string',
            'titles.*' => 'required|string|max:255',
            'descriptions.*' => 'required|string|max:255',
            'images.*' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $titles = [];
        $descriptions = [];
        $images = [];
        $extra_titles = [];

        foreach ($request->titles as $index => $title) {
            //$titles[] = $title;
            //$descriptions[] = $request->descriptions[$index];

            if($request->type == 'slider'){
               $extra_titles[] = $request->extra_titles[$index];
            }

            if ($request->hasFile('images') && $request->file('images')[$index]) {
                $image = $request->file('images')[$index];
                $imageName = time();
                $image->move(public_path('assets/img/contents'), $imageName);
                //$images[] = $imageName;
            }

             // Store content in one table
            $content = new HomeSection();
            $content->type = $request->type; // 'slider', 'custom_software', etc.
            $content->titles = $title;
            $content->descriptions = $request->descriptions[$index];
            $content->images = $images;
            $content->extra_titles = $extra_titles;
            $content->save();
        }

        // // Store content in one table
        // $content = new HomeSection();
        // $content->type = $request->type; // 'slider', 'custom_software', etc.
        // $content->titles = json_encode($titles);
        // $content->descriptions = json_encode($descriptions);
        // $content->images = json_encode($images);
        // $content->extra_titles = json_encode($extra_titles);
        // $content->save();

        return redirect()->back()->with('success', ucfirst($request->type) . ' saved successfully!');
    }
}
