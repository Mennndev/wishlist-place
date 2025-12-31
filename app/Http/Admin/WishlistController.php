<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class WishlistController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    public function index(Request $request)
{
    $query = Wishlist::with('creator')->ordered();

    if ($request->search) {
        $query->where('name', 'like', '%' .  $request->search . '%')
              ->orWhere('location', 'like', '%' .  $request->search . '%');
    }
 
    $wishlists = $query->paginate(12);
    return view('admin.wishlist.index', compact('wishlists'));
}

    public function create()
    {
        return view('admin.wishlist.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'status' => 'required|in: pending,visited',
            'priority' => 'nullable|integer|min:0|max:100',
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = time() . '_' . Str::slug($request->name) . '.' . $image->getClientOriginalExtension();
            $validated['image'] = $image->storeAs('wishlists', $filename, 'public');
        }

        $validated['created_by'] = auth()->id();

        // Set visited_at jika status visited
        if ($validated['status'] === 'visited') {
            $validated['visited_at'] = now();
        }

        Wishlist::create($validated);

        return redirect()
            ->route('admin.wishlist.index')
            ->with('success', '✨ Place added to wishlist successfully!');
    }

    public function edit(Wishlist $wishlist)
    {
        return view('admin.wishlist.edit', compact('wishlist'));
    }

    public function update(Request $request, Wishlist $wishlist)
    {
        $validated = $request->validate([
            'name' => 'required|string|max: 255',
            'location' => 'required|string|max: 255',
            'description' => 'nullable|string|max: 1000',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'status' => 'required|in:pending,visited',
            'priority' => 'nullable|integer|min:0|max:100',
        ]);

        // Handle new image upload
        if ($request->hasFile('image')) {
            // Delete old image
            if ($wishlist->image) {
                Storage::disk('public')->delete($wishlist->image);
            }

            $image = $request->file('image');
            $filename = time() . '_' . Str::slug($request->name) . '.' . $image->getClientOriginalExtension();
            $validated['image'] = $image->storeAs('wishlists', $filename, 'public');
        }

        // Update visited_at based on status
        if ($validated['status'] === 'visited' && $wishlist->status !== 'visited') {
            // Baru di-mark visited
            $validated['visited_at'] = now();
        } elseif ($validated['status'] === 'pending') {
            // Di-reset ke pending
            $validated['visited_at'] = null;
        }

        $wishlist->update($validated);

        return redirect()
            ->route('admin.wishlist.index')
            ->with('success', '💖 Wishlist updated successfully!');
    }

    public function destroy(Wishlist $wishlist)
    {
        // Delete image
        if ($wishlist->image) {
            Storage::disk('public')->delete($wishlist->image);
        }

        $wishlist->delete();

        return redirect()
            ->route('admin.wishlist.index')
            ->with('success', 'Wishlist deleted successfully.');
    }

    /**
     * Quick status toggle
     * INI METHOD YANG DIUPDATE!  ⬇️⬇️⬇️
     */
    public function toggleStatus(Wishlist $wishlist)
    {
        $newStatus = $wishlist->status === 'pending' ? 'visited' : 'pending';

        // Update status dan visited_at
        if ($newStatus === 'visited') {
            $wishlist->update([
                'status' => 'visited',
                'visited_at' => now(), // 👈 Set tanggal kunjungan
            ]);
        } else {
            $wishlist->update([
                'status' => 'pending',
                'visited_at' => null, // 👈 Reset tanggal
            ]);
        }

        $message = $newStatus === 'visited'
            ? '✓ Marked as visited!'
            : '♡ Marked as pending!';

        return back()->with('success', $message);
    }
}
