<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Validation\Rule;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;


class StaffController extends Controller
{
    public function viewStaff(){
        $users = User::all();
        return view('admin.staff.viewStaff', compact('users'));
    }   
    public function createStaff(){
        return view('admin.staff.createStaff');
    }
    public function storeStaff(Request $request){
        $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
        'password' => ['required', 'confirmed'],
        'phone' => ['required', 'string', 'max:20'],
        'image' => ['nullable', 'image', 'mimes:jpg,png,jpeg,webp', 'max:2048'],
        'gender' => ['required', 'string'],
    ]);

    $imagePath = null;

    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('pictures', 'public');
    }

    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'phone' => $request->phone,
        'password' => Hash::make($request->password),
        'gender' => $request->gender,
        'position' => null,
        'status' => 'pending',
        'image' => $imagePath,
    ]);

    event(new Registered($user));

    return redirect()->route('viewStaff')
        ->with('success', 'Registered successfully!');
    }
    public function deleteStaff(User $user){
        $user->delete();
        return redirect()->route('viewStaff')->with('success', 'User deleted successfully!');
    }
    public function searchStaff(Request $request){
        $users = User::where('name', 'LIKE', '%'. $request->search .'%')->get();
        return view('admin.staff.viewStaff', compact('users'));
    }
    public function editStaff($id){
        $user = User::findOrFail($id);
        return view('admin.staff.editStaff', compact('user'));
    }
    public function updateStaff(Request $request, User $user){
         $data = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email,' . $user->id],
        'password' => ['nullable', 'confirmed'],
        'phone' => ['required', 'string', 'max:20'],
        'position'=>['required'],
        'image' => ['nullable', 'image', 'mimes:jpg,png,jpeg,webp', 'max:2048'],
        'gender' => ['required', 'in:Male,Female'],
    ]);

    $data['image'] = null;

    if ($request->hasFile('image')) {
        $data['image'] = $request->file('image')->store('pictures', 'public');
    }
    if($request->filled('password')){
         $data['password'] = Hash::make($request->password);
    } else{
        unset($data['password']);
    }
    $user->update($data);
    return redirect()->route('viewStaff')
    ->with('success', 'Staff updated successfully!');
    }
    public function showStaff($id){
    $user = User::findOrFail($id);
    return view('admin.staff.showStaff',compact('user'));
    }
}

