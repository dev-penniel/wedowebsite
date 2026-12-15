<?php

namespace App\Http\Controllers;

use App\Support\Seo\SeoData;
use Illuminate\View\View;

class ServicesController extends Controller
{
    public function __invoke(): View
    {
        return view('services', [
            'seo' => SeoData::forServices(),
            'services' => config('wedo.services', []),
        ]);
    }
}
