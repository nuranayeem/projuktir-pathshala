<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class StudentService
{
    public function __construct(
        protected FileUploadService $fileUploadService
    ) {}

    /**
     * Create a new student user
     */
    public function createStudent(array $data, ?UploadedFile $profilePhoto = null): User
    {
        $photoPath = null;
        if ($profilePhoto) {
            $photoPath = $this->fileUploadService->uploadProfilePhoto($profilePhoto, 'students/photos');
        }

        $student = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'phone' => $data['phone'] ?? null,
            'role' => 'student',
            'is_approved' => true,
            'profile_photo' => $photoPath,
            'email_verified_at' => now(),
        ]);

        // Assign Spatie student role if role exists
        if (Role::where('name', 'student')->exists()) {
            $student->assignRole('student');
        }

        return $student;
    }
}
