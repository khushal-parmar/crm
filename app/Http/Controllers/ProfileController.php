<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Staff;
use App\Models\StaffDocument;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class ProfileController extends Controller
{
    // ૧. ડોક્યુમેન્ટ અપલોડ કરવા માટે
    public function uploadDocument(Request $request)
    {
        $request->validate([
            'document_type' => 'required|string|max:100',
            'document_file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120', // Max 5MB
        ]);

        $staff = auth()->user();
        $file = $request->file('document_file');
        $fileName = $file->getClientOriginalName();
        $path = $file->store('staff_documents/' . $staff->staff_code, 'public');

        StaffDocument::create([
            'staff_id' => $staff->id,
            'document_type' => $request->document_type,
            'file_path' => $path,
            'file_name' => $fileName,
            'verification_status' => 'Pending',
        ]);

        return back()->with('success', 'Document uploaded successfully!');
    }

    // ૨. ડોક્યુમેન્ટ ડિલીટ કરવા માટે
    public function deleteDocument(StaffDocument $document)
    {
        $user = auth()->user();
        if ($document->staff_id !== $user->id && $user->role !== 'Admin') {
            abort(403);
        }

        Storage::disk('public')->delete($document->file_path);
        $document->delete();

        return back()->with('success', 'Document deleted successfully!');
    }

    // ૩. Digital Signature Pad થી Bond સાઇન કરવા માટે
    public function signBond(Request $request)
    {
        $request->validate([
            'signature_data' => 'required|string',
            'agree_terms' => 'accepted',
        ]);

        $staff = auth()->user();

        if ($staff->bond_status === 'Signed') {
            return back()->with('success', 'Bond is already signed.');
        }

        // Base64 Signature Image ને PNG તરીકે સેવ કરવી
        $imageData = $request->signature_data;
        $imageData = str_replace('data:image/png;base64,', '', $imageData);
        $imageData = str_replace(' ', '+', $imageData);
        $imageName = 'bond_signatures/' . $staff->staff_code . '_' . time() . '.png';

        Storage::disk('public')->put($imageName, base64_decode($imageData));

        $staff->update([
            'bond_status' => 'Signed',
            'bond_signature' => $imageName,
            'bond_signed_at' => now(),
        ]);

        return back()->with('success', 'Employment Bond signed digitally! You can now download your PDF copy.');
    }

    // ૪. Signed Bond નો PDF ડાઉનલોડ કરવા માટે (DomPDF)
    public function downloadBondPdf(Staff $staff)
    {
        $user = auth()->user();
        if ($user->id !== $staff->id && !in_array($user->role, ['Admin', 'Manager'])) {
            abort(403);
        }

        $pdf = Pdf::loadView('pdf.staff_bond', compact('staff'));
        return $pdf->download('Employment_Bond_' . $staff->staff_code . '.pdf');
    }

    // ૫. Admin દ્વારા Document Verify / Reject કરવા માટે
    public function verifyDocument(Request $request, StaffDocument $document)
    {
        if (!in_array(auth()->user()->role, ['Admin', 'Manager'])) {
            abort(403);
        }

        $request->validate([
            'verification_status' => 'required|in:Pending,Verified,Rejected',
        ]);

        $document->update([
            'verification_status' => $request->verification_status,
        ]);

        return back()->with('success', 'Document verification status updated!');
    }
    public function editStaff()
    {
        $user = Auth::guard('web')->user();
        return view('profile.staff', compact('user'));
    }

    public function updateStaff(Request $request)
    {
        $user = Auth::guard('web')->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:staff,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'password' => 'nullable|min:6|confirmed',
        ]);

        $data = $request->only(['name', 'email', 'phone']);
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return back()->with('success', 'Profile updated successfully.');
    }

    public function editClient()
    {
        $client = Auth::guard('client')->user();
        return view('profile.client', compact('client'));
    }

    public function updateClient(Request $request)
    {
        $client = Auth::guard('client')->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'company_name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'password' => 'nullable|min:6|confirmed',
        ]);

        $data = $request->only(['name', 'company_name', 'phone', 'address']);
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $client->update($data);

        return back()->with('success', 'Client profile updated successfully.');
    }
}