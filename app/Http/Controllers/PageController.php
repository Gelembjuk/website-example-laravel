<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    public function __invoke(Request $request, Page $page): View
    {
        // Drafts are visible to administrators only, so they can preview them.
        abort_unless($page->is_published || $request->user()?->is_admin, 404);

        return view('pages.show', ['page' => $page]);
    }
}
