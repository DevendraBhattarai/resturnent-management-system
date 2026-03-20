<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    /**
     * Display menu with all items.
     */
    public function index(Request $request)
    {
        $query = MenuItem::with('category')
            ->where('is_available', true);

        // Filter by category
        if ($request->filled('category')) {
            $query->whereHas('category', function($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        // Filter by type (food/drinks)
        if ($request->filled('type')) {
            $query->whereHas('category', function($q) use ($request) {
                $q->where('type', $request->type);
            });
        }

        // Filter by dietary preferences
        if ($request->filled('vegetarian')) {
            $query->where('is_vegetarian', true);
        }
        if ($request->filled('vegan')) {
            $query->where('is_vegan', true);
        }

        // Search
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Sort
        $sortBy = $request->input('sort', 'popular');
        switch ($sortBy) {
            case 'price_low':
                $query->orderBy('price', 'asc');
                break;
            case 'price_high':
                $query->orderBy('price', 'desc');
                break;
            case 'name':
                $query->orderBy('name', 'asc');
                break;
            default:
                $query->orderBy('is_featured', 'desc')
                      ->orderBy('sort_order')
                      ->orderBy('created_at', 'desc');
        }

        $menuItems = $query->paginate(12);

        // Get categories for filter
        $categories = Category::where('is_active', true)
            ->withCount('menuItems')
            ->orderBy('sort_order')
            ->get();

        // Get featured items
        $featuredItems = MenuItem::where('is_available', true)
            ->where('is_featured', true)
            ->take(6)
            ->get();

        return view('user.menu.index', compact('menuItems', 'categories', 'featuredItems'));
    }

    /**
     * Display a specific menu item.
     */
    public function show($slug)
    {
        $menuItem = MenuItem::with(['category'])
            ->where('slug', $slug)
            ->where('is_available', true)
            ->firstOrFail();

        // Get related items from same category
        $relatedItems = MenuItem::where('category_id', $menuItem->category_id)
            ->where('id', '!=', $menuItem->id)
            ->where('is_available', true)
            ->take(4)
            ->get();

        return view('user.menu.show', compact('menuItem', 'relatedItems'));
    }

    /**
     * Display items by category.
     */
    public function category($slug)
    {
        $category = Category::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $menuItems = MenuItem::where('category_id', $category->id)
            ->where('is_available', true)
            ->orderBy('sort_order')
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('user.menu.category', compact('category', 'menuItems'));
    }

    /**
     * Get featured items.
     */
    public function featured()
    {
        $featuredItems = MenuItem::with('category')
            ->where('is_available', true)
            ->where('is_featured', true)
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('user.menu.featured', compact('featuredItems'));
    }
}