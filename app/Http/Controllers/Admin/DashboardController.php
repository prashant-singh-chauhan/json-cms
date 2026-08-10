<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Models\PageStructure;
use App\Models\Post;
use App\Models\Service;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'pageCount' => PageStructure::count(),
            'serviceCount' => Service::count(),
            'postCount' => Post::count(),
            'newInquiryCount' => Inquiry::where('status', 'new')->count(),
        ]);
    }
}
