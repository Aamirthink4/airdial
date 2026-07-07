<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HomepageSection;
use App\Models\CourseCategory;
use App\Models\CourseSpecialization;
use App\Models\Page;
use App\Models\Banner;
use App\Models\Campus;
use App\Models\ManagementTeam;
use App\Models\AdvisoryTeam;
use App\Models\FounderMessage;
use App\Models\Blog;
use App\Models\Contact;
use App\Models\Team;

class WebController extends Controller
{
    public function homePage()
    {
		
		$banners = Banner::active()->get();
        $sections = HomepageSection::where('active', 1)->orderBy('priority')->get();
        $sliders = HomepageSection::where(['active'=>1,'type'=>'Slider'])->get();
        $СustomSolutions = HomepageSection::where(['active'=>1,'type'=>'Сustom Software Solutions'])->get();
        $aboutUsFirst = HomepageSection::where(['active'=>1,'type'=>'About Us'])->first();
        $OurDevelopmentProcess = HomepageSection::where(['active'=>1,'type'=>'Our Development Process'])->get();
        $YourBenefitswithUs = HomepageSection::where(['active'=>1,'type'=>'Your Benefits with Us'])->get();

      
        $industries = Page::select('title', 'id', 'slug','image')->where('menu_id', 3)->get();
        return view('web.index', compact('sections', 'banners','industries','sliders','СustomSolutions','aboutUsFirst','OurDevelopmentProcess','YourBenefitswithUs'));
    }


    public function industry()
    {
		$industries = Page::select('title', 'id', 'slug','image')->where('menu_id', 3)->get();
        return view('web.serve', compact('industries'));
    }

    public function managementTeam()
    {
		$teams = Team::all();
        return view('web.management-team', compact('teams'));
    }

    public function teamDetail(Request $request)
    {
        $id = $request->query('id');
		$member = Team::where('id',$id)->first();
        return view('web.team-detail', compact('member'));
    }

    public function aboutus()
    {
        $aboutUs = HomepageSection::where(['active'=>1,'type'=>'About Us'])->get();

        return view('web.about', compact('aboutUs'));
    }

    public function showByCategory($categorySlug)
    {
        $category = CourseCategory::where('slug', $categorySlug)->first();
        $specializations = CourseSpecialization::where('course_category_id', $category->id)->get();

        return view('course-list', compact('category', 'specializations'));
    }

    public function showCourseDetails($categorySlug, $slug)
    {
        $category = CourseCategory::where('slug', $categorySlug)->first();
        $specialization = CourseSpecialization::where('slug', $slug)->first();

        return view('course-view', compact('category', 'specialization'));
    }

    public function viewPage(Request $request, $slug)
    {
        try{

            $page = Page::where('slug', $slug)->first();
            if(empty($page)){
                abort(404);
            }

            return view('page-view', compact('page'));

        }catch(\Exception $e){
            abort(404);
        }
    }
	
	public function campuses(Request $request, $state)
    {
        $campuses = Campus::where('state', $state)->get();

        return view('campus-list', compact('campuses'));
    }

    public function campusDetails(Request $request, $id)
    {
        $campus = Campus::where('id', $id)->first();

        return view('campus', compact('campus'));
    }
	
	public function getSpecialisations($courseSlug) {

        $specialisations = CourseSpecialization::where('course_category_id', $courseSlug)->get();
        $options = '<option value="">Select Specialisation</option>';
        foreach ($specialisations as $specialisation) {
            $options .= '<option value="' . $specialisation->id . '">' . $specialisation->name . '</option>';
        }
        return response()->json($options);
    }
    
    public function getStates($specialisationSlug) {
        $states = getStates();
        $options = '<option value="">Select State</option>';
        foreach ($states as $state) {
            $options .= '<option value="' . $state . '">' . $state . '</option>';
        }
        return response()->json($options);
    }

    public function searchCampus(Request $request)
    {
        $query = Campus::query();

        $searched_state = $request->state_search;
        $searched_course_category_id = $request->course_category_id;
        $searched_course_specialization_id = $request->course_specialization_id;


        if ($request->filled('state_search')) {
            $query->where('state', $request->input('state_search'));
        }

        if ($request->filled('course_category_id')) {
            $query->whereHas('courses', function($q) use ($request) {
                $q->where('campus_courses.course_category_id', $request->input('course_category_id'));
            });
        }
    
        if ($request->filled('course_specialization_id')) {
            $query->whereHas('courses', function($q) use ($request) {
                $q->where('campus_courses.course_specialization_id', $request->input('course_specialization_id'));
            });
        }

        $campuses = $query->get();

        
        return view('campus-list', compact('campuses', 'searched_state', 'searched_course_category_id', 'searched_course_specialization_id'));
    }
	
	public function storeContact(Request $request)
    {
		try{
			$request->validate([
				'name' => 'required|string|max:255',
				'email' => 'required|email|max:255',
				'message' => 'nullable|string',
			]);

			Contact::create([
				'name' => $request->input('name'),
				'email' => $request->input('email'),
				'mobile' => $request->input('mobile'),
				'message' => $request->input('message'),
			]);

			return back()->with('success', 'Your message has been sent successfully!');
		}catch(\Exception $e){
			return back()->with('error', $e->getMessage());
		}
    }
	
	public function showManagementTeam()
    {
        // Fetch all active management team members, assuming there's an 'active' column for status
        $managementTeams = ManagementTeam::where('active', 1)->orderBy('sort_order')->get();

        // Pass the data to the view
        return view('management-team', compact('managementTeams'));
    }

    public function showAdvisoryTeam()
    {
        // Fetch all active management team members, assuming there's an 'active' column for status
        $advisoryTeams = AdvisoryTeam::where('active', 1)->orderBy('sort_order')->get();

        // Pass the data to the view
        return view('advisory-team', compact('advisoryTeams'));
    }
	
	public function showFounderMessage()
    {
        // Fetch all active management team members, assuming there's an 'active' column for status
        $founderMessage = FounderMessage::where('active', 1)->first();

        // Pass the data to the view
        return view('founder-msg', compact('founderMessage'));
    }

 
}
