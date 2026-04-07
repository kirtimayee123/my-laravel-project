<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;
use App\Models\Service;
use App\Models\Project;
use App\Models\Client;
use App\Models\Testimonial;
use App\Models\Post;
use App\Models\Enquiry;
use App\Models\WhyUs;
use App\Models\ProcessStep;

class FrontController extends Controller
{
    private function settings()
    {
        return Setting::allKeyed();
    }

    public function home()
    {
        $settings = $this->settings();
        $services = Service::where('is_active', 1)->orderBy('order')->take(6)->get();
        $projects = Project::where('is_active', 1)->where('is_featured', 1)->orderBy('order')->take(3)->get();
        $testimonials = Testimonial::where('is_active', 1)->orderBy('order')->get();
        $clients = Client::where('is_active', 1)->orderBy('order')->take(6)->get();
        $whyUs = WhyUs::where('is_active', 1)->orderBy('order')->get();
        $process = ProcessStep::where('is_active', 1)->orderBy('order')->get();
        return view('pages.home', compact('settings','services','projects','testimonials','clients','whyUs','process'));
    }

    public function about()
    {
        $settings = $this->settings();
        $whyUs = WhyUs::where('is_active', 1)->orderBy('order')->get();
        return view('pages.about', compact('settings','whyUs'));
    }

    public function services()
    {
        $settings = $this->settings();
        $services = Service::where('is_active', 1)->orderBy('order')->get();
        return view('pages.services', compact('settings','services'));
    }

    public function work()
    {
        $settings = $this->settings();
        $featured = Project::where('is_active', 1)->where('is_featured', 1)->orderBy('order')->get();
        $more = Project::where('is_active', 1)->where('is_featured', 0)->orderBy('order')->get();
        return view('pages.work', compact('settings','featured','more'));
    }

    public function clients()
    {
        $settings = $this->settings();
        $clubs = Client::where('is_active', 1)->where('category', 'club')->orderBy('order')->get();
        $leagues = Client::where('is_active', 1)->where('category', 'league')->orderBy('order')->get();
        $venues = Client::where('is_active', 1)->where('category', 'venue')->orderBy('order')->get();
        $international = Client::where('is_active', 1)->where('category', 'international')->orderBy('order')->get();
        $academies = Client::where('is_active', 1)->where('category', 'academy')->orderBy('order')->get();
        $testimonials = Testimonial::where('is_active', 1)->orderBy('order')->get();
        return view('pages.clients', compact('settings','clubs','leagues','venues','international','academies','testimonials'));
    }

    public function insights()
    {
        $settings = $this->settings();
        $featured = Post::where('is_active', 1)->where('is_featured', 1)->orderBy('order')->first();
        $posts = Post::where('is_active', 1)->where('is_featured', 0)->orderBy('order')->get();
        return view('pages.insights', compact('settings','featured','posts'));
    }

    public function post($slug)
    {
        $settings = $this->settings();
        $post = Post::where('slug', $slug)->where('is_active', 1)->firstOrFail();
        $related = Post::where('is_active', 1)->where('id', '!=', $post->id)->orderBy('order')->take(3)->get();
        return view('pages.post', compact('settings','post','related'));
    }

    public function contact()
    {
        $settings = $this->settings();
        $services = Service::where('is_active', 1)->orderBy('order')->get();
        return view('pages.contact', compact('settings','services'));
    }

    public function submitContact(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'service' => 'nullable|string|max:255',
            'message' => 'nullable|string|max:2000',
        ]);

        Enquiry::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'service' => $request->service,
            'message' => $request->message,
            'status' => 'new',
        ]);

        return redirect()->route('contact')->with('success', 'Your message has been sent! We will get back to you within 48 hours.');
    }
}
