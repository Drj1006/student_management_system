<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function download(Document $document)
    {
        $extension = pathinfo($document->file_path, PATHINFO_EXTENSION);

        return Storage::download($document->file_path, 'document-' . $document->id . '.' . $extension);
    }

    public function destroy(Document $document)
    {
        Storage::delete($document->file_path);
        $document->delete();

        return back();
    }
}