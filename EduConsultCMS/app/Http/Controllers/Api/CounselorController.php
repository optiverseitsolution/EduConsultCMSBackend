<?php
//
//namespace App\Http\Controllers\Api;
//
//use App\Http\Controllers\Controller;
//use Illuminate\Http\Request;
//
//class CounselorController extends Controller
//{
//    /**
//     * Display a listing of the resource.
//     */
//    public function index()
//    {
//        //
//    }
//
//    /**
//     * Store a newly created resource in storage.
//     */
//    public function store(Request $request)
//    {
//        //
//    }
//
//    /**
//     * Display the specified resource.
//     */
//    public function show(string $id)
//    {
//        //
//    }
//
//    /**
//     * Update the specified resource in storage.
//     */
//    public function update(Request $request, string $id)
//    {
//        //
//    }
//
//    /**
//     * Remove the specified resource from storage.
//     */
//    public function destroy(string $id)
//    {
//        //
//    }
//}


//namespace App\Http\Controllers\Api;
//
//use App\Http\Controllers\Controller;
//use App\Models\Counselor;
//use Illuminate\Http\Request;
//use Illuminate\Support\Facades\Storage;
//
//class CounselorController extends Controller
//{
//    // GET: /api/counselors
//    public function index(Request $request)
//    {
//        $counselors = Counselor::when($request->search, function ($q) use ($request) {
//            $q->where('name', 'like', '%' . $request->search . '%')
//                ->orWhere('email', 'like', '%' . $request->search . '%')
//                ->orWhere('counseling_country', 'like', '%' . $request->search . '%');
//        })->latest()->get();
//
//        return response()->json([
//            'success' => true,
//            'data' => $counselors
//        ]);
//    }
//
//    // POST: /api/counselors
//
//    public function store(Request $request)
//    {
//        $request->validate([
//            'name'                => 'required|string',
//            'email'               => 'required|email|unique:counselors,email',
//            'counseling_country'  => 'required|string',
//            'image'               => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
//            'status'              => 'required|boolean'
//        ]);
//
//        $imagePath = null;
//
//        if ($request->hasFile('image')) {
//            $imagePath = $request->file('image')->store('counselors', 'public');
//        }
//
//        try {
//            $counselor = Counselor::create([
//                'name'               => $request->name,
//                'email'              => $request->email,
//                'counseling_country' => $request->counseling_country,
//                'image'              => $imagePath,
//                'status'             => $request->status
//            ]);
//
//            return response()->json([
//                'success' => true,
//                'message' => 'Counselor created successfully',
//                'data' => $counselor
//            ], 201);
//
//        } catch (\Exception $e) {
//            return response()->json([
//                'success' => false,
//                'message' => 'Failed to create counselor',
//                'error' => $e->getMessage()
//            ], 500);
//        }
//    }
//
//    // GET: /api/counselors/{id}
//    public function show($id)
//    {
//        return response()->json([
//            'success' => true,
//            'data' => Counselor::findOrFail($id)
//        ]);
//    }
//
//    // UPDATE: /api/counselors/{id}
//    public function update(Request $request, $id)
//    {
//        $counselor = Counselor::findOrFail($id);
//
//        $request->validate([
//            'name' => 'required|string',
//            'email' => 'required|email|unique:counselors,email,' . $id,
//            'counseling_country' => 'required|string',
//            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
//            'status' => 'required|boolean'
//        ]);
//
//        if ($request->hasFile('image')) {
//            if ($counselor->image) {
//                Storage::disk('public')->delete($counselor->image);
//            }
//            $counselor->image = $request->file('image')->store('counselors', 'public');
//        }
//
//        $counselor->update($request->only([
//            'name',
//            'email',
//            'counseling_country',
//            'status'
//        ]));
//
//        return response()->json([
//            'success' => true,
//            'message' => 'Counselor updated successfully',
//            'data' => $counselor
//        ]);
//    }
//
//    // DELETE: /api/counselors/{id}
//    public function destroy($id)
//    {
//        $counselor = Counselor::findOrFail($id);
//
//        if ($counselor->image) {
//            Storage::disk('public')->delete($counselor->image);
//        }
//
//        $counselor->delete();
//
//        return response()->json([
//            'success' => true,
//            'message' => 'Counselor deleted successfully'
//        ]);
//    }
//
//    // PATCH: /api/counselors/{id}/status
//    public function toggleStatus(Request $request, $id)
//    {
//        $request->validate([
//            'status' => 'required|boolean'
//        ]);
//
//        $counselor = Counselor::findOrFail($id);
//        $counselor->status = $request->status;
//        $counselor->save();
//
//        return response()->json([
//            'success' => true,
//            'message' => 'Status updated successfully',
//            'data' => $counselor
//        ]);
//    }
//}


namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Counselor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CounselorController extends Controller
{
    // GET: /api/counselors
    public function index(Request $request)
    {
        $counselors = Counselor::when($request->search, function ($q) use ($request) {
            $q->where('name', 'like', '%' . $request->search . '%')
                ->orWhere('email', 'like', '%' . $request->search . '%')
                ->orWhere('counseling_country', 'like', '%' . $request->search . '%');
        })->latest()->get();

        return response()->json([
            'success' => true,
            'data' => $counselors
        ]);
    }

    // POST: /api/counselors
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:counselors,email',
            'counseling_country' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'status' => 'required|boolean'
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {

            $uploadedFile = $request->file('image');
            $fileHash = md5_file($uploadedFile->getRealPath());

            // Find existing counselor with same image hash
            $existingCounselor = Counselor::whereNotNull('image')
                ->get()
                ->first(function ($counselor) use ($fileHash) {
                    $existingPath = storage_path('app/public/' . $counselor->image);

                    if (file_exists($existingPath)) {
                        return md5_file($existingPath) === $fileHash;
                    }
                    return false;
                });

            if ($existingCounselor) {
                $imagePath = $existingCounselor->image;
            } else {
                $imagePath = $uploadedFile->store('counselors', 'public');
            }
        }

        $counselor = new Counselor();
        $counselor->name = $data['name'];
        $counselor->email = $data['email'];
        $counselor->counseling_country = $data['counseling_country'];
        $counselor->image = $imagePath;
        $counselor->status = $data['status'];
        $counselor->save();

        return response()->json([
            'success' => true,
            'message' => 'Counselor created successfully',
            'data' => $counselor
        ], 201);
    }

    // GET: /api/counselors/{id}
    public function show($id)
    {
        return response()->json([
            'success' => true,
            'data' => Counselor::findOrFail($id)
        ]);
    }

    // UPDATE: /api/counselors/{id}
    public function update(Request $request, $id)
    {
        $counselor = Counselor::findOrFail($id);

        $data = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:counselors,email,' . $id,
            'counseling_country' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'status' => 'required|boolean'
        ]);

        if ($request->hasFile('image')) {

            $uploadedFile = $request->file('image');
            $fileHash = md5_file($uploadedFile->getRealPath());

            $existingCounselor = Counselor::whereNotNull('image')
                ->where('id', '!=', $id)
                ->get()
                ->first(function ($c) use ($fileHash) {
                    $existingPath = storage_path('app/public/' . $c->image);

                    if (file_exists($existingPath)) {
                        return md5_file($existingPath) === $fileHash;
                    }
                    return false;
                });

            if ($existingCounselor) {
                $counselor->image = $existingCounselor->image;
            } else {
                // delete old image only if new one is stored
                if ($counselor->image) {
                    Storage::disk('public')->delete($counselor->image);
                }
                $counselor->image = $uploadedFile->store('counselors', 'public');
            }
        }

        $counselor->name = $data['name'];
        $counselor->email = $data['email'];
        $counselor->counseling_country = $data['counseling_country'];
        $counselor->status = $data['status'];
        $counselor->save();

        return response()->json([
            'success' => true,
            'message' => 'Counselor updated successfully',
            'data' => $counselor
        ]);
    }

    // DELETE: /api/counselors/{id}
    public function destroy($id)
    {
        $counselor = Counselor::findOrFail($id);

        if ($counselor->image) {
            Storage::disk('public')->delete($counselor->image);
        }

        $counselor->delete();

        return response()->json([
            'success' => true,
            'message' => 'Counselor deleted successfully'
        ]);
    }

    // PATCH: /api/counselors/{id}/status
    public function toggleStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|boolean'
        ]);

        $counselor = Counselor::findOrFail($id);
        $counselor->status = $request->status;
        $counselor->save();

        return response()->json([
            'success' => true,
            'message' => 'Status updated successfully',
            'data' => $counselor
        ]);
    }
}
