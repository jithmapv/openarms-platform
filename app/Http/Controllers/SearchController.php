<?php

namespace App\Http\Controllers;

use App\Models\ResourcePersonProfile;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = ResourcePersonProfile::query()
            ->where('verification_status', 'verified')
            ->with([
                'user:id,name,email',
                'user.servicePrograms:id,resource_person_id,price',
            ]);

        /** 🔎 Search */
        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->whereHas('user', function ($u) use ($search) {
                    $u->where('name', 'ILIKE', "%{$search}%");
                })
                ->orWhere('bio', 'ILIKE', "%{$search}%")
                ->orWhereJsonContains('modalities', $search);
            });
        }

        /** ⭐ Minimum rating */
        if ($request->filled('min_rating')) {
            $query->where('average_rating', '>=', (float) $request->min_rating);
        }

        /** 🚚 Delivery mode */
        if ($request->filled('delivery_mode')) {
            $query->whereJsonContains('modalities', $request->delivery_mode);
        }

        /** 🔃 Sorting */
        match ($request->get('sort_by', 'rating')) {
            'reviews' => $query->orderByDesc('total_reviews'),
            'experience' => $query->orderByDesc('years_of_experience'),
            default => $query->orderByDesc('average_rating'),
        };

        /** 📄 Pagination (ALWAYS paginator) */
        $professionals = $query->paginate(12)->withQueryString();

        return view('search.index', [
            'professionals' => $professionals,
        ]);
    }
}
