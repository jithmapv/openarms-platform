<?php

namespace App\Http\Controllers;

use App\Models\ResourcePersonProfile;
use App\Models\ServiceProgram;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = ResourcePersonProfile::with(['user', 'qualifications', 'services'])
            ->where('verification_status', 'verified');

        // Filter by modalities (specializations)
        if ($request->filled('modalities')) {
            $modalities = is_array($request->modalities)
                ? $request->modalities
                : [$request->modalities];
            foreach ($modalities as $modality) {
                $query->whereJsonContains('modalities', $modality);
            }
        }

        // Filter by languages
        if ($request->filled('languages')) {
            $languages = is_array($request->input('languages'))
                ? $request->input('languages')
                : [$request->input('languages')];
            foreach ($languages as $language) {
                $query->whereJsonContains('languages', $language);
            }
        }

        // Filter by delivery mode
        if ($request->filled('delivery_mode')) {
            $query->where('delivery_mode', $request->delivery_mode);
        }

        // Filter by minimum rating
        if ($request->filled('min_rating')) {
            $query->where('average_rating', '>=', $request->min_rating);
        }

        // Filter by price range
        if ($request->filled('max_price')) {
            $query->whereHas('services', function ($q) use ($request) {
                $q->where('price', '<=', $request->max_price);
            });
        }

        // Search by name or bio or modalities
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('user', function ($userQuery) use ($search) {
                    $userQuery->where('name', 'like', '%' . $search . '%');
                })
                ->orWhere('bio', 'like', '%' . $search . '%');
                // Note: JSON search is database-specific, PostgreSQL uses different syntax
            });
        }

        // Sort
        $sortBy = $request->get('sort_by', 'rating');
        switch ($sortBy) {
            case 'rating':
                $query->orderBy('average_rating', 'desc');
                break;
            case 'experience':
                $query->orderBy('years_experience', 'desc');
                break;
            case 'reviews':
                $query->orderBy('total_reviews', 'desc');
                break;
            case 'name':
                $query->join('users', 'resource_person_profiles.user_id', '=', 'users.id')
                     ->orderBy('users.name', 'asc')
                     ->select('resource_person_profiles.*');
                break;
        }

        $professionals = $query->paginate(12);

        return view('search.index', [
            'vm' => [
                'title' => 'Search Professionals',
                'professionals' => $professionals,
            ],
        ]);
    }
}
