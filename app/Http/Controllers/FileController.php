<?php

namespace App\Http\Controllers;

use App\Models\File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FileController extends Controller
{
    public function index()
    {
        $files = File::latest()->get();
        return view('files', compact('files'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|file|max:2048',
        ]);

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $path = $file->store('public/uploads');
            
            File::create([
                'name' => $request->input('name') ?? $file->getClientOriginalName(),
                'path' => $path,
            ]);
        }

        return back()->with('success', 'File uploaded successfully.');
    }

    public function update(Request $request, $id)
    {
        $request->validate(['name' => 'required|string|max:255']);
        
        $file = File::findOrFail($id);
        $file->update(['name' => $request->name]);
        
        return back()->with('success', 'File renamed.');
    }

    public function destroy($id)
    {
        $file = File::findOrFail($id);
        
        if ($file->path && Storage::exists($file->path)) {
            Storage::delete($file->path);
        }
        
        $file->delete();
        
        return back()->with('success', 'File deleted.');
    }
}
