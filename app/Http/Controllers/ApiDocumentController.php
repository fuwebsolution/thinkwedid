<?php

namespace App\Http\Controllers;

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ApiDocument;
use Illuminate\Support\Facades\Storage;

class ApiDocumentController extends Controller
{
    public function index()
    {
       
        $docs = ApiDocument::latest()->get();
        return view('developer.manage_api_docs', compact('docs'));
    }

    public function create()
    {
         
        return view('developer.upload_api_docs');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'nullable',
            'file' => 'required|file|mimes:pdf,md'
        ]);

        $path = $request->file('file')->store('api_docs');

        ApiDocument::create([
            'title' => $request->title,
            'description' => $request->description,
            'file_path' => $path,
        ]);

        return redirect()->route('api-docs.index')->with('success', 'Document uploaded successfully.');
    }

    public function edit($id)
    {
        $doc = ApiDocument::findOrFail($id);
        return view('developer.api_docs.edit', compact('doc'));
    }

    public function update(Request $request, $id)
    {
        $doc = ApiDocument::findOrFail($id);

        $request->validate([
            'title' => 'required',
            'description' => 'nullable',
            'file' => 'nullable|file|mimes:pdf,md'
        ]);

        $data = $request->only('title', 'description');

        if ($request->hasFile('file')) {
            // delete old
            Storage::delete($doc->file_path);
            $data['file_path'] = $request->file('file')->store('api_docs');
        }

        $doc->update($data);

        return redirect()->route('api-docs.index')->with('success', 'Document updated successfully.');
    }

    public function destroy($id)
    {
        $doc = ApiDocument::findOrFail($id);
        Storage::delete($doc->file_path);
        $doc->delete();
        return redirect()->route('api-docs.index')->with('success', 'Document deleted successfully.');
    }
}
