<?php

namespace App\Http\Controllers;

use App\Services\RegistrationService;
use App\Models\EducationFee;
use App\Models\Faq;
use App\Models\SchoolProfile;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    protected RegistrationService $registrationService;

    public function __construct(RegistrationService $registrationService)
    {
        $this->registrationService = $registrationService;
    }

    /**
     * Show the registration form.
     */
    public function create()
    {
        $faqs = Faq::active()->ordered()->get();
        $profile = SchoolProfile::first();

        return view('pendaftaran', compact('faqs', 'profile'));
    }

    /**
     * Show SPMB information landing page.
     */
    public function info()
    {
        $profile = SchoolProfile::first();
        $faqs = Faq::active()->ordered()->limit(6)->get();
        $educationFees = EducationFee::activeOrLatestSet();
        $educationFee = $educationFees->first();

        return view('ppdb-info', compact('profile', 'faqs', 'educationFee', 'educationFees'));
    }

    /**
     * Download SPMB brochure file.
     */
    public function downloadBrochure()
    {
        $relativePath = ltrim((string) config('services.school_assets.brochure_path', 'storage/images/brosur.jpeg'), '/\\');
        $filePath = public_path($relativePath);

        abort_if(! is_file($filePath), 404, 'File brosur belum tersedia.');

        $downloadName = (string) config('services.school_assets.brochure_filename', basename($filePath));

        return response()->download($filePath, $downloadName);
    }

    /**
     * Store a new registration.
     */
    public function store(Request $request)
    {
        $request->validate([
            'child_name' => 'required|string|max:255',
            'birth_place' => 'nullable|string|max:255',
            'birth_date' => 'nullable|date',
            'gender' => 'nullable|in:L,P',
            'address' => 'nullable|string',
            'academic_year' => 'nullable|string|max:20',
            'photo' => 'nullable|image|max:2048',
            'father_name' => 'required|string|max:255',
            'mother_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'father_phone' => 'nullable|string|max:20',
            'mother_phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'parent_address' => 'nullable|string',
            'agreement' => 'accepted',
        ], [
            'agreement.accepted' => 'Silakan centang persetujuan data sebelum kirim pendaftaran.',
        ]);

        $childData = $request->only(['child_name', 'birth_place', 'birth_date', 'gender', 'address', 'academic_year']);
        $parentData = $request->only(['father_name', 'mother_name', 'phone', 'father_phone', 'mother_phone', 'email']);
        $parentData['address'] = $request->input('parent_address');
        $photo = $request->file('photo');

        $this->registrationService->store($childData, $parentData, $photo);

        return redirect()->route('pendaftaran')
            ->with('success', 'Pendaftaran berhasil dikirim! Kami akan menghubungi Anda segera.');
    }
}
