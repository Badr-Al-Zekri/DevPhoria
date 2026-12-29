<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        $query = $request->query('query');
        $query = is_string($query) ? mb_substr(trim($query), 0, 100) : '';
        $results = [];

        // Search the visible text of the home page, without tags or Blade directives.
        $homeContent = File::get(resource_path('views/pages/home.blade.php'));
        $homeText = strip_tags(preg_replace('/^\s*@\w+.*$|\{\{.*?\}\}/m', '', $homeContent));

        if ($query !== '' && mb_stripos($homeText, $query) !== false) {
            $results[] = [
                'title' => 'Home Page',
                'url' => route('home'),
                'description' => 'The word "' . $query . '" was found on the home page.'
            ];
        }

        return view('pages.search-results', ['query' => $query, 'results' => $results]);
    }
}
