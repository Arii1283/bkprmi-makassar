<?php

namespace App\Http\Controllers;

use App\Models\Institution;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class InstitutionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $institutions = Institution::with('user')->latest()->paginate(10);
        return view('dashboard.institutions.index', compact('institutions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.institutions.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'address' => 'required|string',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'website' => 'nullable|url|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:active,inactive'
        ]);

        $data = $request->all();
        $data['user_id'] = auth()->id();
        $data['slug'] = Str::slug($request->name);

        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('institutions/logos', 'public');
            $data['logo'] = $logoPath;
        }

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('institutions/images', 'public');
            $data['image'] = $imagePath;
        }

        Institution::create($data);

        return redirect()->route('dashboard')->with('success', 'Lembaga berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Institution $institution)
    {
        return view('dashboard.institutions.show', compact('institution'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Institution $institution)
    {
        return view('dashboard.institutions.edit', compact('institution'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Institution $institution)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'address' => 'required|string',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'website' => 'nullable|url|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:active,inactive'
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->name);

        if ($request->hasFile('logo')) {
            // Hapus logo lama jika ada
            if ($institution->logo) {
                Storage::disk('public')->delete($institution->logo);
            }
            $logoPath = $request->file('logo')->store('institutions/logos', 'public');
            $data['logo'] = $logoPath;
        }

        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            if ($institution->image) {
                Storage::disk('public')->delete($institution->image);
            }
            $imagePath = $request->file('image')->store('institutions/images', 'public');
            $data['image'] = $imagePath;
        }

        $institution->update($data);

        return redirect()->route('dashboard')->with('success', 'Lembaga berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Institution $institution)
    {
        if ($institution->logo) {
            Storage::disk('public')->delete($institution->logo);
        }
        
        if ($institution->image) {
            Storage::disk('public')->delete($institution->image);
        }
        
        $institution->delete();

        return redirect()->route('dashboard')->with('success', 'Lembaga berhasil dihapus!');
    }

    /**
     * Toggle status lembaga
     */
    public function toggleStatus(Institution $institution)
    {
        $newStatus = $institution->status === 'active' ? 'inactive' : 'active';
        $institution->update(['status' => $newStatus]);

        $message = $newStatus === 'active' ? 'Lembaga berhasil diaktifkan!' : 'Lembaga berhasil dinonaktifkan!';

        return redirect()->route('dashboard')->with('success', $message);
    }
} 