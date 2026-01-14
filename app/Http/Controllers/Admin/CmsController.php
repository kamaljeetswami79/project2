<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CmsContent;
use Illuminate\Support\Facades\File;

class CmsController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request)
    {
        if ($request->route()->getName() === 'admin.cms.homepage.what-we-do') {
            $section = 'what_we_do';
            $files = [];
        }elseif($request->route()->getName() === 'admin.cms.homepage.research'){
            $section = 'research';
            $directory = storage_path('app/public'); // sirf safe directory
            $files = collect(File::allFiles($directory))->map(function ($file) use ($directory) {
                return [
                    'name' => $file->getFilename(),
                    'path' => str_replace($directory . '/', '', $file->getPathname()),
                ];
            });
        }elseif($request->route()->getName() === 'admin.cms.homepage.experinces'){
            $section = 'experinces';
            $files = [];
        }elseif($request->route()->getName() === 'admin.cms.homepage.banner'){
            $section = 'banner';
            $files = [];
        }else {
            $section = 'who_we_are';
            $files = [];
        }
        $key = 'homepage_' . $section;
        $content = CmsContent::firstOrCreate(['key' => $key]);
        return view('cms.index', compact('content', 'section','files'));
    }


    public function update_new(Request $request, $section)
    {
        // dd($request->all());
        if (!in_array($section, ['who_we_are', 'what_we_do', 'banner','experinces'])) {
            abort(404);
        }

        $key = 'homepage_' . $section;
        $content = CmsContent::firstOrCreate(['key' => $key]);
        $data = $request->except(['_token', '_method']);

        try {
            foreach ($request->allFiles() as $field => $files) {

                // Check if the field is multiple files (array)
                if (is_array($files)) {
                    $storedPaths = [];

                    foreach ($files as $file) {
                        if ($file) {
                            $path = $file->store('cms/home', 'public');
                            $storedPaths[] = $path;
                        }
                    }

                    // Merge with existing images if any
                    if (!empty($content->content[$field])) {
                        $storedPaths = array_merge($content->content[$field], $storedPaths);
                    }

                    $data[$field] = $storedPaths;

                } else { // single file
                    if ($files) {
                        // delete old file if exists
                        if (!empty($content->content[$field]) && \Storage::disk('public')->exists($content->content[$field])) {
                            \Storage::disk('public')->delete($content->content[$field]);
                        }
                        $path = $files->store('cms/home', 'public');
                        $data[$field] = $path;
                    } else {
                        unset($data[$field]);
                    }
                }
            }

            $content->content = array_merge($content->content ?? [], $data);
            $content->save();

            return redirect()->back()->with('success', 'Section updated successfully.');
        } catch (\Exception $e) {
            \Log::error($e);
            return redirect()->back()->with('error', 'An error occurred while updating the section.');
        }
    }

}
