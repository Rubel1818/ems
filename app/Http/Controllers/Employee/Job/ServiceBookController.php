<?php

namespace App\Http\Controllers\Employee\job;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\StaffServiceBook as ServiceBook;

class ServiceBookController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validation
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'file_path' => 'required|mimes:pdf,jpg,jpeg,png|max:5120', // Max 5MB
        ]);

        try {
            // 2. File Handling
            if ($request->hasFile('file_path')) {
                $file = $request->file('file_path');

                // Create a unique name: user_id_timestamp.extension
                $fileName = $request->user_id . '_' . time() . '.' . $file->getClientOriginalExtension();

                // Store in 'public/service_books' folder
                $path = $file->storeAs('service_books', $fileName, 'public');

                // 3. Database Entry (Update if exists, or Create new)
                ServiceBook::updateOrCreate(
                    ['user_id' => $request->user_id],
                    [
                        'file_path' => $path,
                        'uploaded_by' => auth()->id(), // Current logged-in AO/Admin
                    ]
                );

                return back()->with('success', 'সার্ভিস বুক সফলভাবে আপলোড করা হয়েছে।');
            }
        } catch (\Exception $e) {
            return back()->with('error', 'ফাইল আপলোডে সমস্যা হয়েছে: ' . $e->getMessage());
        }
    }
}
