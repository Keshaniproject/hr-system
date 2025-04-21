<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;



class UserController extends Controller
{
    /**
     * Show the registration form.
     */
    public function showRegistrationForm()
    {
        return view('register');
    }

    /**
     * Handle user registration.
     */
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'password_confirmation' => 'required|string|min:8',
        ]);

        try {
            // Create a new user
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'type' => 0,
            ]);

            // Automatically log in the user after registration
            Auth::login($user);

            return redirect()->route('login')->with('success', 'Registration successful! Welcome to your dashboard.');
        } catch (\Exception $e) {
            Log::error("User registration failed: " . $e->getMessage());
            return back()->with('error', 'Something went wrong during registration. Please try again.')->withInput();
        }
    }

    /**
     * Show the login form.
     */
    public function showLoginForm()
    {
        return view('welcome');
    }

    /**
     * Handle user login.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Attempt to authenticate the user
        if (auth()->attempt($credentials)) {
            $user = auth()->user(); // Get the authenticated user
            return $this->redirectUserByType($user);
        }

        // If authentication fails
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    protected function redirectUserByType($user)
    {


        if ($user->type == '0') {
            //            dd('uhyhh');
            return redirect()->route('user.category')->with('success', 'Welcome back!');
        } elseif ($user->type == '1') {
            return redirect()->route('admin.category')->with('success', 'Welcome back, Admin!');
        } else {
            return redirect()->route('user.category');
        }
    }

    /**
     * Show the dashboard.
     */
    //    public function dashboard()
//    {
//        $posts=Post::all();
//        return view('admin.dashboard',compact('posts')); // Adjust the path to match your view
//    }

    /**
     * Handle user logout.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'You have been logged out successfully.');
    }

    // public function index()
    // {
    //     // Fetch the first 6 projects
    //     $projects = Project::with('sp_category')->take(6)->get();

    //     // Fetch all categories
    //     $categories = SpCategory::all();

    //     // Fetch the last 3 approved blog posts
    //     $recentBlogs = Post::where('status', 'Approve')
    //         ->orderBy('updated_at', 'desc')
    //         ->take(3)
    //         ->get();

    //     // Pass the data to the view
    //     return view('frontend.index', compact('projects', 'categories', 'recentBlogs'));
    // }
    // public function about()
    // {
    //     return view('frontend.about');
    // }

    // public function contact()
    // {
    //     return view('frontend.contact');
    // }
    // public function blog()
    // {
    //     return view('blog');
    // }
    // public function service()
    // {
    //     $services = Service::with('spCategory')->get(); // Fetch all services with their category
    //     return view('frontend.service', compact('services')); // Pass data to the Blade view
    // }
    // public function service_details($id)
    // {
    //     // Fetch the service by ID
    //     $service = Service::findOrFail($id);

    //     // Pass the service data to the view
    //     return view('frontend.service_details', compact('service'));
    // }
    // // public function project()
    // // {
    // //     $projects = Project::with('sp_category')->get(); // Eager load the category
    // //     $categories = SpCategory::all(); // Fetch all categories

    // //     return view('frontend.project', compact('projects', 'categories'));
    // // }


    // public function project()
    // {
    //     // Define the category IDs to exclude (BPO: 6, Education: 7)
    //     $excludedCategoryIds = [6, 7];

    //     // Fetch projects, excluding those with categories having ID 6 and 7
    //     $projects = Project::with('sp_category')
    //         ->whereHas('sp_category', function ($query) use ($excludedCategoryIds) {
    //             $query->whereNotIn('id', $excludedCategoryIds);
    //         })
    //         ->get();

    //     // Fetch categories, excluding BPO and Education
    //     $categories = SpCategory::whereNotIn('id', $excludedCategoryIds)->get();

    //     return view('frontend.project', compact('projects', 'categories'));
    // }



    // public function project_details($id)
    // {
    //     $project = Project::with('sp_category')->findOrFail($id);
    //     $previousProjectId = Project::where('id', '<', $id)->max('id');
    //     $nextProjectId = Project::where('id', '>', $id)->min('id');

    //     return view('frontend.project_details', compact('project', 'previousProjectId', 'nextProjectId')); // Pass the project data to the view
    // }

    // public function edu()
    // {
    //     // Fetch courses sorted by status ('close' courses at the bottom) and in descending order of creation
    //     $courses = Course::query()
    //         ->orderByRaw("CASE WHEN status = 'close' THEN 1 ELSE 0 END") // Close courses at the bottom
    //         ->orderBy('created_at', ) // Descending order by creation date
    //         ->get();

    //     // Pass the courses to the 'frontend.edu' view
    //     return view('frontend.edu', compact('courses'));
    // }

    // public function edu_details($id)
    // {
    //     $course = Course::findOrFail($id);
    //     $previousCourseId = Course::where('id', '<', $id)->max('id'); // Example for previous course
    //     $nextCourseId = Course::where('id', '>', $id)->min('id'); // Example for next course

    //     return view('frontend.edu_details', compact('course', 'previousCourseId', 'nextCourseId'));
    // }

    // public function apply($id)
    // {

    //     $courses = Course::all();
    //     $selectedCourse = Course::findOrFail($id);
    //     return view('frontend.edu_user_request', compact('courses', 'selectedCourse'));
    // }



    // public function sendContactForm(Request $request)
    // {
    //     // Validate the incoming data
    //     $request->validate([
    //         'name' => 'required|string|max:255',
    //         'email' => 'required|email',
    //         'message' => 'required|string',
    //     ]);

    //     // Get the user's details
    //     $name = $request->input('name');
    //     $email = $request->input('email');
    //     $messageContent = $request->input('message');

    //     // Send the admin notification email
    //     Mail::to('support@keenrabbits.biz')->send(new ContactFormMail($name, $email, $messageContent));

    //     // Send the thank-you email to the user
    //     Mail::to($email)->send(new ContactFormConfirmation($name, $email));

    //     // Redirect back with success message
    //     return back()->with('success', 'Your message has been sent successfully! We will reply to you soon.');
    // }

    // public function job()
    // {
    //     // Retrieve all career posts from the database
    //     $careerPosts = CareerPost::all();

    //     // Pass the career posts to the 'frontend.job' view
    //     return view('frontend.job', compact('careerPosts'));
    // }

    // public function job_details($id)
    // {
    //     // Retrieve the career post by its ID
    //     $careerPost = CareerPost::findOrFail($id);

    //     // Pass the career post to the 'frontend.job_details' view
    //     return view('frontend.job_details', compact('careerPost'));
    // }

    // public function show_job(CareerPost $careerPost)
    // {
    //     $careerPosts = CareerPost::all();
    //     return view('frontend.view_job', compact('careerPost'));
    // }
}
