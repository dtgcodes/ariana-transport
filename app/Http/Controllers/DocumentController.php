<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function index(Request $request)
    {
        $query = Document::query();
        if ($request->search) $query->where('document_name', 'like', "%{$request->search}%");
        if ($request->type) $query->where('document_type', $request->type);
        $documents = $query->latest()->paginate(15)->withQueryString();
        return view('documents.index', compact('documents'));
    }

    public function create() { return view('documents.create'); }

    public function store(Request $request)
    {
        $request->validate([
            'document_name'    => 'required|string',
            'document_type'    => 'required|string',
            'file'             => 'required|file|max:10240',
            'documentable_type'=> 'required|string',
            'documentable_id'  => 'required|integer',
            'notes'            => 'nullable|string',
        ]);
        $file = $request->file('file');
        $path = $file->store('documents', 'public');
        Document::create([
            'document_name'     => $request->document_name,
            'document_type'     => $request->document_type,
            'file_path'         => $path,
            'file_name'         => $file->getClientOriginalName(),
            'file_size'         => $file->getSize(),
            'mime_type'         => $file->getMimeType(),
            'documentable_type' => $request->documentable_type,
            'documentable_id'   => $request->documentable_id,
            'notes'             => $request->notes,
        ]);
        return redirect()->back()->with('success', 'Document uploaded.');
    }

    public function show(Document $document)
    {
        return Storage::disk('public')->download($document->file_path, $document->file_name);
    }

    public function destroy(Document $document)
    {
        Storage::disk('public')->delete($document->file_path);
        $document->delete();
        return redirect()->back()->with('success', 'Document deleted.');
    }

    public function edit(Document $document) { abort(404); }
    public function update(Request $request, Document $document) { abort(404); }
}
