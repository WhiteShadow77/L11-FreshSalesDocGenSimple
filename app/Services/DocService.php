<?php

namespace App\Services;

use App\Jobs\GenerateDocumentJob;
use App\Models\DocumentTemplate;
use App\Models\GeneratedDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use PhpParser\Comment\Doc;

class DocService
{
    public function getAll()
    {
        return GeneratedDocument::all();
    }

    public function getTemplateSettingPage()
    {
        $docs = GeneratedDocument::with('documentTemplate')->latest()->get();
        $docs = compact('docs');
        $template = DocumentTemplate::first();
        if ($template) {
            $docs['downloadedTemplate'] = $template->name;
            $docs['downloadedTemplateUrl'] = Storage::disk('template')->url($template->file_path);
        }
        return view('dashboard', $docs);
    }

    public function generate(Request $request, ?string &$errorMessage = null, ?int &$code = null)
    {
        if($request->has('json_payload')) {
            $data = json_decode($request->json_payload, true);
        } else {
            $data = $request->all();
        }

        if (json_last_error() !== JSON_ERROR_NONE) {
            $errorMessage = 'Invalid JSON: ' . json_last_error_msg();
            $code = 400;
            return false;
        }

        $template = DocumentTemplate::latest()->first();
        if (!$template) {
            $errorMessage =  'Please upload a template first.';
            $code = 409;
            return false;
        }

        GenerateDocumentJob::dispatch($template, $data);
        return true;
    }

    public function deleteById(int $id)
    {
        $document = GeneratedDocument::where('id', $id)->first();
        Storage::disk('public')->delete($document->file_path);

        $document->delete();
    }
}