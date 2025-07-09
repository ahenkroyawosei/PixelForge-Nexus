<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\File;
use App\Models\User;
use Illuminate\Http\Request;

class Pcontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $profile = User::findorfail($id);
        return view('dashboard.profile.show' ,compact('profile'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $profile = User::findorfail($id);
        return view('dashboard.profile.edit' ,compact('profile'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
         $request->validate([
            'name' => 'required|min:2|max:200|string',
            'contact' => 'required|digits:10',
            'email' => 'required|email',
            'image' => 'nullable|max:3000|mimes:jpeg,png,jpg',
            
         ],
         [
            'name.required' => 'Enter your name',
            'name.min' => 'Name name characters are less',
            'name.max' => 'Name name characters are many',
            'name.string' => 'Enter letters only',
            
            'contact.required' => 'Enter your contact',
            'contact.digits' => 'Numbers only, Max length 10',
            'email.required' => 'Email required',
            
             'email.email' => 'Enter email format',
             
             'image.max' => 'Maximum size is 3MB',
            'image.mimes' => 'Upload .jpg, .png, jpeg images',
            
            
         ]
         );

         $profile = User::findorfail($id);

        if($request->hasfile('image')){
            File::delete(public_path($profile->profile_photo_path));
            $profile_photo_path = $request->file('image');
            $fileName = $profile_photo_path->store('','public');
            $filePath = '/uploads/'.$fileName;
            $profile->profile_photo_path = $filePath;
        }
        
        $profile->name = $request->name;
       
        $profile->contact = $request->contact;
        $profile->email = $request->email;
    
         $profile->save();

         flash()->success('Profile updated successfully');
    
        return redirect()->route('profile.show',$profile->id);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
