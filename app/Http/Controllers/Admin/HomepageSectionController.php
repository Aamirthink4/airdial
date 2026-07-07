<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomepageSection;
use App\Models\HomepageSectionSlide;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;


class HomepageSectionController extends Controller
{
    public function index()
    {
        $sections = HomepageSection::orderBy('id','asc')->get();
        return view('admin.homepage_sections.index', compact('sections'));
    }

    public function create()
    {
        return view('admin.homepage_sections.create');
    }

    public function store(Request $request)
    {
        try{
            $request->validate([
                'heading' => 'required',
                'type' => 'required|string',
                'content' => 'required_if:type,content',
                'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            ]);
    
            $data = [
                'heading' => $request->heading,
                'type' => $request->type,
                'active' => $request->has('active'),
                'content' => $request->content,
            ];
    
            // Handle image upload
            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $fileName = time() . '_' . $file->getClientOriginalName(); // Unique filename
                $filePath = 'assets/img/contents/' . $fileName; // Relative path for database
                $file->move(public_path('assets/img/contents'), $fileName);
                $data['image'] = $filePath; // Save path in database
            }

            HomepageSection::create($data);
            toastr()->success('Section created successfully.');
            return redirect()->route('homepage_sections.index');
        }catch(\Exception $e){
            toastr()->error($e->getMessage());
            return back();
        }
        
    }

    public function edit(HomepageSection $homepageSection)
    {
        return view('admin.homepage_sections.edit', compact('homepageSection'));
    }

    public function update(Request $request, HomepageSection $homepageSection)
    {
        try {
            $request->validate([
                'heading' => 'required',
                'type' => 'required|string',
                'content' => 'required_if:type,content',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            ]);
    
            $data = [
                'heading' => $request->heading,
                'type' => $request->type,
                'active' => $request->has('active'),
                'content' => $request->content,
            ];
    
            // Handle image upload
            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $fileName = time() . '_' . $file->getClientOriginalName(); // Unique filename
                $filePath = 'assets/img/contents/' . $fileName; // Relative path for database
                $file->move(public_path('assets/img/contents'), $fileName);
                $data['image'] = $filePath; // Save path in database
            }

          
    
            $homepageSection->update($data);
    
            toastr()->success('Section updated successfully.');
            return redirect()->route('homepage_sections.index');
        } catch (\Exception $e) {
            toastr()->error($e->getMessage());
            return back()->withInput();
        }
    }
    
    public function destroy(HomepageSection $homepageSection)
    {
        $homepageSection->delete();
        return redirect()->route('homepage_sections.index')->with('success', 'Section deleted successfully.');
    }

    public function toggleActive(HomepageSection $homepageSection)
    {
        $homepageSection->active = !$homepageSection->active;
        $homepageSection->save();
        return redirect()->route('homepage_sections.index')->with('success', 'Section status updated successfully.');
    }
}
