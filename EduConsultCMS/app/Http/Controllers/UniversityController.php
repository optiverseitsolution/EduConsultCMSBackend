<?php

namespace App\Http\Controllers;

use App\Http\Requests\UniversityCreateRequest;
use App\Http\Requests\UniversityStatusRequest;
use App\Http\Requests\UniversityUpdateRequest;
use App\Http\Resources\UniversityResource;
use App\Models\University;

class UniversityController extends Controller
{
    public function index()
    {
        $universities = University::all();
        return UniversityResource::collection($universities);
    }


    public function store(UniversityCreateRequest $request)
    {
        $data = $request->validated();

        $imagePath = $request->file('logo')->store('university', 'public');

        $university = new University();
        $university->logo = $imagePath;
        $university->university_name = $data['university_name'];
        $university->country = $data['country'];
        $university->city = $data['city'];
        $university->partner_type = $data['partner_type'];
        $university->programs = $data['programs'];
        $university->application_fee = $data['application_fee'];
        $university->status = $data['status'];

        $university->save();

        return new UniversityResource($university);
    }

   
    public function show(University $university)
    {
        return new UniversityResource($university);
    }

    
    public function update(UniversityUpdateRequest $request, University $university)
    {
        $data = $request->validated();
        
        if ($request->hasFile('logo')) {
            $imagePath = $request->file('logo')->store('university', 'public');
            $university->logo = $imagePath;
        }

        $university->university_name = $data['university_name'];
        $university->country = $data['country'];
        $university->city = $data['city'];
        $university->partner_type = $data['partner_type'];
        $university->programs = $data['programs'];
        $university->application_fee = $data['application_fee'];
        $university->status = $data['status'];

        $university->save();
        
        return new UniversityResource($university);
    }

   
    public function destroy(University $university)
    {
        $university->delete();
        return response()->noContent();
    }

    public function universityStatus(UniversityStatusRequest $request, University $university)
    {
        $data = $request->validated();
         
        $university->update($data);

        return new UniversityResource($university);
    }
}
