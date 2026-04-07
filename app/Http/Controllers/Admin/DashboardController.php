<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\Project;
use App\Models\Client;
use App\Models\Post;
use App\Models\Enquiry;
use App\Models\Testimonial;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'services' => Service::count(),
            'projects' => Project::count(),
            'clients' => Client::count(),
            'posts' => Post::count(),
            'enquiries' => Enquiry::count(),
            'new_enquiries' => Enquiry::where('status', 'new')->count(),
            'testimonials' => Testimonial::count(),
        ];
        $recent_enquiries = Enquiry::orderBy('created_at', 'desc')->take(5)->get();
        return view('admin.dashboard', compact('stats', 'recent_enquiries'));
    }
}
