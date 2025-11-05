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

        // Folder path inside GitHub repo
        $folderPath = 'images/'; // You can change this to any folder name
        $filePath = $folderPath . $filename;

        // Read file content and encode to base64
        $content = base64_encode(file_get_contents($image->getRealPath()));

        // GitHub API URL
        $url = "https://api.github.com/repos/" 
            . env('GITHUB_USERNAME') . "/" 
            . env('GITHUB_REPO') . "/contents/" 
            . $filePath;

        // Send PUT request to GitHub
        $response = Http::withToken(env('GITHUB_TOKEN'))->put($url, [
            'message' => 'Upload image ' . $filename . ' to images folder',
            'content' => $content,
            'branch' => env('GITHUB_BRANCH', 'main'),
        ]);

        if ($response->successful()) {
            $data = $response->json();
            $uploadedFilePath = $data['content']['path'] ?? $filePath;

            // Build jsDelivr CDN URL
            $cdnUrl = "https://cdn.jsdelivr.net/gh/" 
                . env('GITHUB_USERNAME') . "/"
                . env('GITHUB_REPO') . "@"
                . env('GITHUB_BRANCH', 'main') . "/"
                . $uploadedFilePath;

            return back()
                ->with('success', 'Image uploaded successfully!')
                ->with('githubUrl', $cdnUrl);
        } else {
            return back()->withErrors([
                'upload' => 'Failed to upload to GitHub: ' . $response->body()
            ]);
        }
    }

}
