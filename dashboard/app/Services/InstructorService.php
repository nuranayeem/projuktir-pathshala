<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class InstructorService
{
    public function __construct(
        protected FileUploadService $fileUploadService
    ) {}

    /**
     * Create a new instructor user directly by admin
     */
    public function createInstructor(array $data, ?UploadedFile $profilePhoto = null, ?UploadedFile $resume = null): User
    {
        $photoPath = null;
        if ($profilePhoto) {
            $photoPath = $this->fileUploadService->uploadProfilePhoto($profilePhoto, 'instructors/photos');
        }

        $resumePath = null;
        if ($resume) {
            $resumePath = $this->fileUploadService->uploadResume($resume);
        }

        $isApproved = array_key_exists('is_approved', $data) ? (bool)$data['is_approved'] : true;

        $instructor = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'phone' => $data['phone'] ?? null,
            'role' => 'instructor',
            'is_approved' => $isApproved,
            'approval_reason' => $isApproved ? ($data['approval_reason'] ?? 'Created directly by administrator') : null,
            'specialization' => $data['specialization'] ?? null,
            'bio' => $data['bio'] ?? null,
            'years_experience' => $data['years_experience'] ?? null,
            'highest_degree' => $data['highest_degree'] ?? null,
            'field_of_study' => $data['field_of_study'] ?? null,
            'linkedin' => $data['linkedin'] ?? null,
            'twitter' => $data['twitter'] ?? null,
            'facebook' => $data['facebook'] ?? null,
            'youtube' => $data['youtube'] ?? null,
            'profile_photo' => $photoPath,
            'resume' => $resumePath,
            'email_verified_at' => now(),
        ]);

        // Assign Spatie instructor role if exists
        if (Role::where('name', 'instructor')->exists()) {
            $instructor->assignRole('instructor');
        }

        return $instructor;
    }
}
