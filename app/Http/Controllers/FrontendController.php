<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HomepageSection;
use App\Models\CourseCategory;
use App\Models\CourseSpecialization;
use App\Models\Page;
use App\Models\Menu;
use App\Models\Banner;
use App\Models\Campus;
use App\Models\ManagementTeam;
use App\Models\AdvisoryTeam;
use App\Models\FounderMessage;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\Contact;
use App\Models\Enquiry;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

use Illuminate\Support\Facades\Validator;
class FrontendController extends Controller
{
    public function home()
    {
		
		$banners = Banner::active()->get();
        $sections = HomepageSection::where('active', 1)->orderBy('priority')->get();

        return view('home', compact('sections', 'banners'));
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
            
            if (empty($page)) {
                $page = Menu::where('slug', $slug)->first();
        
                if (empty($page)) {
                    abort(404);
                }
            }
        
            return view('web.page-view', compact('page'));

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
    public function createEnquery(Request $request){
        try{
                $validator = Validator::make($request->post(), [
                    'name' => 'required',
                    'email' => 'required|email',
                    'mobile' => 'required|numeric|digits:10',
                    'message' => 'required',
                ]);
                $obj = [
                    'name' => $request->post('name'),
                    'email' => $request->post('email'),
                    'phone' => $request->post('mobile'),
                    'message' => $request->post('message'),
                ];
                Enquiry::create($obj);
                try {
                    $userName  = $request->post('name');
                    $userEmail = $request->post('email');
                    $userPhone = $request->post('mobile');
                    $userMsg   = $request->post('message');
                    $toEmail   = "enquiry@airdial.in";

                    $htmlContent = '
                    <div style="font-family: Arial, sans-serif; font-size: 14px; color: #333;">
                        <h2 style="background: #f2f2f2; padding: 10px; border-radius: 5px;">New Enquiry Received</h2>
                        <p>You have received a new enquiry from your website. Details are below:</p>
                        <table border="1" cellpadding="8" cellspacing="0" style="border-collapse: collapse; width: 100%;">
                            <tr style="background: #f9f9f9;"><td><b>Name</b></td><td>'.htmlspecialchars($userName).'</td></tr>
                            <tr><td><b>Email</b></td><td>'.htmlspecialchars($userEmail).'</td></tr>
                            <tr style="background: #f9f9f9;"><td><b>Phone</b></td><td>'.htmlspecialchars($userPhone).'</td></tr>
                            <tr><td><b>Message</b></td><td>'.nl2br(htmlspecialchars($userMsg)).'</td></tr>
                        </table>
                        <p style="margin-top: 20px; font-size: 12px; color: #555;">This mail was generated automatically from your website enquiry form.</p>
                    </div>
                    ';

                Mail::send([], [], function ($message) use ($userEmail, $userName, $htmlContent) {
                $message->from('info@airdial.in', 'Website Enquiry') // SMTP fixed
                ->replyTo($userEmail, $userName) // user ka email
                ->to($toEmail)
                ->subject('New Website Enquiry')
                ->html($htmlContent);
    });
                } catch (\Exception $e) {
                    Log::error('Mail not sent: ' . $e->getMessage());
                }
                return back()->with('success', 'Your message has been sent successfully!');
                
        }catch(\Exception $e){
			Log::error('Mail not sent: ' . $e->getMessage());
		}
    }
	public function handleEnquiryForm(Request $request) {
        if ($request->ajax()) {
            $validator = Validator::make($request->post(), [
                'name' => 'required',
                'email' => 'required|email',
                'phone' => 'required|numeric|digits:10',
                'message' => 'required',
            ]);

            if ($validator->fails()) {
                
                $errors = $validator->errors()->getMessages();

                $response = array(
                    'error' => true,
                    'eType' => 'field',
                    'errors' => $errors,
                    'msg' => 'Validation failed'
                );

                return response()->json($response);

            } else {

                $obj = [
                    'name' => $request->post('name'),
                    'email' => $request->post('email'),
                    'phone' => $request->post('phone'),
                    'message' => $request->post('message'),
                ];
                $isAdded = Enquiry::create($obj);
                try {
                    $userName  = $request->post('name');
                    $userEmail = $request->post('email');
                    $userPhone = $request->post('phone');
                    $userMsg   = $request->post('message');
                    $toEmail   = "enquiry@airdial.in";

                    $htmlContent = '
                    <div style="font-family: Arial, sans-serif; font-size: 14px; color: #333;">
                        <h2 style="background: #f2f2f2; padding: 10px; border-radius: 5px;">New Enquiry Received</h2>
                        <p>You have received a new enquiry from your website. Details are below:</p>
                        <table border="1" cellpadding="8" cellspacing="0" style="border-collapse: collapse; width: 100%;">
                            <tr style="background: #f9f9f9;"><td><b>Name</b></td><td>'.htmlspecialchars($userName).'</td></tr>
                            <tr><td><b>Email</b></td><td>'.htmlspecialchars($userEmail).'</td></tr>
                            <tr style="background: #f9f9f9;"><td><b>Phone</b></td><td>'.htmlspecialchars($userPhone).'</td></tr>
                            <tr><td><b>Message</b></td><td>'.nl2br(htmlspecialchars($userMsg)).'</td></tr>
                        </table>
                        <p style="margin-top: 20px; font-size: 12px; color: #555;">This mail was generated automatically from your website enquiry form.</p>
                    </div>
                    ';

                Mail::send([], [], function ($message) use ($userEmail, $userName, $htmlContent) {
                $message->from('info@airdial.in', 'Website Enquiry')
                ->replyTo($userEmail, $userName)
                ->to($toEmail)
                ->subject('New Website Enquiry')
                ->html($htmlContent);
                });
                }catch (\Exception $e) {
                    Log::error('Mail not sent: ' . $e->getMessage());
                }

                if ($isAdded) {
                    $response = array(
                        'error' => false,                               
                        'msg' => 'Thank you for contacting us. Our team will get back to you shortly.'
                    );
                } else {
                    $response = array(
                        'error' => true,
                        'eType' => 'final',
                        'msg' => 'Something went wrong.'
                    );
                }

                return response()->json($response);

            }

        } else {
            $response = array(
                'error' => true,
                'eType' => 'final',
                'msg' => 'Something went wrong'
            );

            return response()->json($response);
        }
    }
	public function showFounderMessage()
    {
        // Fetch all active management team members, assuming there's an 'active' column for status
        $founderMessage = FounderMessage::where('active', 1)->first();

        // Pass the data to the view
        return view('founder-msg', compact('founderMessage'));
    }

public function blogs(Request $request)
{
    $blogs = Blog::with('category')
        ->where('active', 1)
        ->when($request->search, function ($query) use ($request) {
            $query->where(function ($q) use ($request) {

                // Search in blog title
                $q->where('title', 'like', '%' . $request->search . '%')

                    // Search in category title
                    ->orWhereHas('category', function ($cat) use ($request) {
                        $cat->where('title', 'like', '%' . $request->search . '%');
                    });
            });
        })
        ->orderBy('publish_date', 'desc')
        ->paginate(9);

    return view('web.blog', compact('blogs'));
}

    // BLOG DETAILS
    public function blogDetails(Request $request, $slug)
    {
        // CURRENT BLOG
        $blog = Blog::with('category')
            ->where('slug', $slug)
            ->where('active', 1)
            ->firstOrFail();

        //  SEARCH + LATEST BLOGS
        $latestBlogs = Blog::with('category')
            ->where('active', 1)
            ->where('id', '!=', $blog->id)

            ->when($request->search, function ($query) use ($request) {
                $query->where(function ($q) use ($request) {

                    //  search in blog title
                    $q->where('title', 'like', '%' . $request->search . '%')

                        //  search in category title
                        ->orWhereHas('category', function ($cat) use ($request) {
                            $cat->where('title', 'like', '%' . $request->search . '%');
                        });
                });
            })

            ->orderBy('publish_date', 'desc')
            ->limit(6)
            ->get();

        $categories = BlogCategory::where('status', 1)->get();

        return view('web.blog-details', compact('blog', 'latestBlogs', 'categories'));
    }
}
