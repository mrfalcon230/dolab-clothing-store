<?php

declare(strict_types=1);

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Governorate;
use Illuminate\Contracts\View\View;

class PageController extends Controller
{
    public function shipping(): View
    {
        return view('pages.shipping', [
            'governorates' => Governorate::query()->active()->ordered()->get(),
        ]);
    }

    public function returns(): View
    {
        return view('pages.returns');
    }

    public function sizes(): View
    {
        return view('pages.sizes');
    }
}
