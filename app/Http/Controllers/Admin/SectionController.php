<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Sections;

class SectionController extends Controller
{   
    public function sectionFirst()
    {
        $data = Sections::first();

        return view('sections.first',compact('data'));
    }

    public function sectionFirstStore(Request $request)
    {

        $request->validate([
            'image' => 'required|max:255',
            'imgheader' => 'required|max:255',
            'subheader' => 'required',
            'cta_url' => 'required|max:255',
            'color' => 'required|max:255',
        ], [
            'image.required' => 'Hero Image is required',
            'imgheader.required' => 'Image header is required',
            'subheader.required' => 'Image Sub Header is required',
            'cta_url.required' => 'CTA URL is required',
            'color.required' => 'Please choose a color',
        ]);

        $section = Sections::first();
        $section->image_url = $request->image;
        $section->header = $request->imgheader;
        $section->sub_header_1= $request->subheader;
        $section->cta_1 = $request->cta_url;
        $section->image_url = $request->image;
        $section->colour_code = $request->color;
        $section->save();

        return back()->with('success', 'Section updated successfully');
    }

    public function sectionSecond()
    {
        $data = Sections::skip(1)->first();

        return view('sections.second',compact('data'));
    }

    public function sectionSecondStore(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'header' => 'required|max:255',
            'sub_header_1' => 'required',
            'sub_header_2' => 'required',
            'cta_1' => 'required|max:255',
            'cta_2' => 'required|max:255',
        ], [
            'header.required' => 'Header is required',
            'sub_header_1.required' => 'Sub Header 1 is required',
            'sub_header_2.required' => 'Sub Header 2 is required',
            'cta_1.required' => 'CTA URL 1 is required',
            'cta_2.required' => 'CTA URL 2 is required',
        ]);

        $section = Sections::skip(1)->first();
        $section->header = $request->header;
        $section->sub_header_1= $request->sub_header_1;
        $section->sub_header_2= $request->sub_header_2;
        $section->cta_1 = $request->cta_1;
        $section->cta_2 = $request->cta_2;
        $section->save();

        return back()->with('success', 'Section updated successfully');
    }

    public function sectionThird()
    {
        $data = Sections::skip(1)->first();

        return view('sections.third',compact('data'));
    }

    public function sectionThirdStore(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'header' => 'required|max:255',
            'sub_header_1' => 'required',
            'cta_1' => 'required|max:255',
            'cta_2' => 'required|max:255',
        ], [
            'header.required' => 'Header is required',
            'sub_header_1.required' => 'Sub Header 1 is required',
            'cta_1.required' => 'CTA URL 1 is required',
            'cta_2.required' => 'CTA URL 2 is required',
        ]);

        $section = Sections::skip(2)->first();
        $section->header = $request->header;
        $section->sub_header_1= $request->sub_header_1;
        $section->cta_1 = $request->cta_1;
        $section->cta_2 = $request->cta_2;
        $section->save();

        return back()->with('success', 'Section updated successfully');
    }
}
