<?php

namespace App\Http\Controllers\Api\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Bundle;
use App\Models\Course;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BundleController extends Controller
{
    /**
     * Display listing of bundles for instructor.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Bundle::where('vendor_id', $request->user()->id)
            ->withCount('courses')
            ->with(['courses:id,title,featured_image,regular_price,sale_price'])
            ->latest();

        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where('title', 'like', "%{$search}%");
        }

        if ($request->has('status') && !empty($request->status)) {
            $query->where('status', $request->status);
        }

        $bundles = $query->paginate(15);

        $bundles->getCollection()->transform(function ($b) {
            $b->featured_image_url = $b->featured_image ? asset('storage/' . $b->featured_image) : null;
            return $b;
        });

        return response()->json([
            'success' => true,
            'data' => $bundles
        ]);
    }

    /**
     * Display a single bundle.
     */
    public function show(Request $request, $id): JsonResponse
    {
        $bundle = Bundle::where('vendor_id', $request->user()->id)
            ->with(['courses:id,title,featured_image,regular_price,sale_price,difficulty,category'])
            ->withCount('courses')
            ->findOrFail($id);

        $bundle->featured_image_url = $bundle->featured_image ? asset('storage/' . $bundle->featured_image) : null;

        return response()->json([
            'success' => true,
            'data' => $bundle
        ]);
    }

    /**
     * Store a new course bundle.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'courses' => 'required',
            'featured_image' => 'nullable|image|max:5120',
            'status' => 'required|in:active,inactive',
        ]);

        $coursesInput = $request->input('courses');
        if (is_string($coursesInput)) {
            $coursesInput = json_decode($coursesInput, true) ?? explode(',', $coursesInput);
        }
        $coursesList = is_array($coursesInput) ? $coursesInput : [];

        if (count($coursesList) < 2) {
            return response()->json([
                'success' => false,
                'message' => 'Please select at least 2 courses for this bundle.',
            ], 422);
        }

        // Ensure instructor owns these courses
        $ownedCourses = Course::whereIn('id', $coursesList)
            ->where('instructor_id', $request->user()->id)
            ->count();

        if ($ownedCourses !== count($coursesList)) {
            return response()->json([
                'success' => false,
                'message' => 'You can only bundle courses that you own.',
            ], 403);
        }

        $imagePath = null;
        if ($request->hasFile('featured_image')) {
            $imagePath = $request->file('featured_image')->store('bundles', 'public');
        }

        $bundle = Bundle::create([
            'vendor_id' => $request->user()->id,
            'title' => trim($validated['title']),
            'description' => $validated['description'],
            'price' => $validated['price'],
            'status' => $validated['status'],
            'approval_status' => 'pending',
            'featured_image' => $imagePath,
        ]);

        $bundle->courses()->attach($coursesList);

        $bundle->load('courses:id,title,featured_image,regular_price,sale_price');
        $bundle->featured_image_url = $bundle->featured_image ? asset('storage/' . $bundle->featured_image) : null;

        return response()->json([
            'success' => true,
            'message' => 'Bundle created successfully and submitted for admin review.',
            'data' => $bundle,
        ], 201);
    }

    /**
     * Update an existing bundle.
     */
    public function update(Request $request, $id): JsonResponse
    {
        $bundle = Bundle::where('vendor_id', $request->user()->id)->findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'courses' => 'required',
            'featured_image' => 'nullable|image|max:5120',
            'status' => 'required|in:active,inactive',
        ]);

        $coursesInput = $request->input('courses');
        if (is_string($coursesInput)) {
            $coursesInput = json_decode($coursesInput, true) ?? explode(',', $coursesInput);
        }
        $coursesList = is_array($coursesInput) ? $coursesInput : [];

        if (count($coursesList) < 2) {
            return response()->json([
                'success' => false,
                'message' => 'Please select at least 2 courses for this bundle.',
            ], 422);
        }

        $ownedCourses = Course::whereIn('id', $coursesList)
            ->where('instructor_id', $request->user()->id)
            ->count();

        if ($ownedCourses !== count($coursesList)) {
            return response()->json([
                'success' => false,
                'message' => 'You can only bundle courses that you own.',
            ], 403);
        }

        $imagePath = $bundle->featured_image;
        if ($request->hasFile('featured_image')) {
            if ($imagePath) {
                Storage::disk('public')->delete($imagePath);
            }
            $imagePath = $request->file('featured_image')->store('bundles', 'public');
        }

        $bundle->update([
            'title' => trim($validated['title']),
            'description' => $validated['description'],
            'price' => $validated['price'],
            'status' => $validated['status'],
            'featured_image' => $imagePath,
        ]);

        $bundle->courses()->sync($coursesList);

        $bundle->load('courses:id,title,featured_image,regular_price,sale_price');
        $bundle->featured_image_url = $bundle->featured_image ? asset('storage/' . $bundle->featured_image) : null;

        return response()->json([
            'success' => true,
            'message' => 'Bundle updated successfully.',
            'data' => $bundle,
        ]);
    }

    /**
     * Delete bundle.
     */
    public function destroy(Request $request, $id): JsonResponse
    {
        $bundle = Bundle::where('vendor_id', $request->user()->id)->findOrFail($id);

        if ($bundle->featured_image) {
            Storage::disk('public')->delete($bundle->featured_image);
        }

        $bundle->courses()->detach();
        $bundle->delete();

        return response()->json([
            'success' => true,
            'message' => 'Bundle deleted successfully.',
        ]);
    }
}
