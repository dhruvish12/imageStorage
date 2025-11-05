<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ImageUploadController extends Controller
{
     public function index()
    {
        return view('upload');
    }

    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|max:5120', // max 5MB
        ]);

        $image = $request->file('image');
        $filename = time() . '_' . $image->getClientOriginalName();

        // Read file content and encode to base64
        $content = base64_encode(file_get_contents($image->getRealPath()));

        $url = "https://api.github.com/repos/" . env('GITHUB_USERNAME') . "/" . env('GITHUB_REPO') . "/contents/" . $filename;

        $response = Http::withToken(env('GITHUB_TOKEN'))->put($url, [
            'message' => 'Upload image ' . $filename,
            'content' => $content,
            'branch' => env('GITHUB_BRANCH', 'main'),
        ]);

        if ($response->successful()) {
            $data = $response->json();
            $githubUrl = $data['content']['html_url'] ?? null;
            return back()->with('success', 'Image uploaded successfully!')->with('githubUrl', $githubUrl);
        } else {
            return back()->withErrors(['upload' => 'Failed to upload to GitHub: ' . $response->body()]);
        }
    }
}
