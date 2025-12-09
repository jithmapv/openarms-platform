<?php

namespace App\Http\Controllers\ResourcePerson;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CertificateController extends Controller
{
    public function index()
    {
        $certificates = Certificate::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('resource-person.certificates.index', compact('certificates'));
    }

    public function create()
    {
        return view('resource-person.certificates.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'issuing_organization' => 'required|string|max:255',
            'credential_id' => 'nullable|string|max:255',
            'issue_date' => 'nullable|date',
            'expiry_date' => 'nullable|date|after:issue_date',
            'file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120', // 5MB max
        ]);

        // Store the file
        $path = $request->file('file')->store('certificates', 'private');

        Certificate::create([
            'user_id' => Auth::id(),
            'title' => $validated['title'],
            'issuing_organization' => $validated['issuing_organization'],
            'credential_id' => $validated['credential_id'] ?? null,
            'issue_date' => $validated['issue_date'] ?? null,
            'expiry_date' => $validated['expiry_date'] ?? null,
            'file_path' => $path,
            'verification_status' => 'pending',
        ]);

        return redirect()->route('resource-person.certificates.index')
            ->with('success', 'Certificate uploaded successfully. Pending admin verification.');
    }

    public function destroy(Certificate $certificate)
    {
        // Authorize
        if ($certificate->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access');
        }

        // Delete file
        if (Storage::disk('private')->exists($certificate->file_path)) {
            Storage::disk('private')->delete($certificate->file_path);
        }

        $certificate->delete();

        return redirect()->route('resource-person.certificates.index')
            ->with('success', 'Certificate deleted successfully.');
    }
}
