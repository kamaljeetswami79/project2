<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('laravel-examples.users-management', compact('users'));
    }
    
    public function settings()
    {
        $data = Company::first();
        $admin = User::select('name','email')->first();
        return view('company-setting', compact('data','admin'));
    }

    public function storeSettings(Request $request)
    {

        $request->validate([
            'name' => 'required|string|max:255',
            'number' => 'required|string|max:255',
            'header_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'footer_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'favicon' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,ico|max:512',
        ]);

        // Store images
        if ($request->file('header_logo')) {
            $headerLogoPath = $request->file('header_logo')->store('logos', 'public');
        }

        if ($request->file('footer_logo')) {
            $footerLogoPath = $request->file('footer_logo')->store('logos', 'public');
        }

        if ($request->file('favicon')) {
            $faviconPath = $request->file('favicon')->store('favicons', 'public');
        }

        $company =Company::first();

        $company->name = $request->name ?? $company->name;
        $company->phone_number = $request->number ?? $company->number;
        $company->email = $request->email ?? $company->email;
        $company->location = $request->location ?? $company->location;
        $company->logo = $headerLogoPath ?? $company->logo;
        $company->footer_logo = $footerLogoPath ?? $company->footer_logo;
        $company->favicon = $faviconPath ?? $company->favicon;

        $company->save();

        return redirect()->back()->with('success', 'Company details updated successfully');
    }

    public function links(){
        $data = Company::first();
        return view('social_links', compact('data'));

    }

    public function storeLinks(Request $request)
    {

        $request->validate([
            'insta' => 'required|string|max:255',
            'tele' => 'required|string|max:255',
            'whtsp' => 'required|string|max:255',
            'ytube' => 'required|string|max:255',
        ]);

        $company = Company::first();

        $social = $company->social_links ?? [];

        $company->social_links = [
            'insta' => $request->insta ?? ($social['insta'] ?? null),
            'tele'  => $request->tele ?? ($social['tele'] ?? null),
            'whtsp' => $request->whtsp ?? ($social['whtsp'] ?? null),
            'ytube' => $request->ytube ?? ($social['ytube'] ?? null),
            'twitter' => $request->twitter ?? ($social['twitter'] ?? null),
            'linkedin' => $request->linkedin ?? ($social['linkedin'] ?? null),
            'fb' => $request->fb ?? ($social['fb'] ?? null),
            'map' => $request->map ?? ($social['map'] ?? null),
        ];


        $company->save();

        return redirect()->back()->with('success', 'Social links updated successfully');
    }
    
    public function updateSecurity(Request $request){
        // dd($request->all());
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|max:255',
            'pwd' => 'nullable|max:255',
            'cnf_pwd' => 'required_with:pwd|same:pwd|max:255',
        ],
        [
            'cnf_pwd.same' => 'Password and confirmation password do not match',
            'cnf_pwd.required_with' => 'Please confirm your password',
        ]);
        
        $data = User::first();
        $data->name = $request->name;
        $data->email = $request->email;
        
        if($request->pwd){
            $data->password=Hash::make($request->pwd);
        }
        $data->save();
        
        return redirect()->back()->with('Success', 'Security details has been updated successfully');
    }
}
