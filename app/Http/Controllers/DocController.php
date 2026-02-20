<?php

namespace App\Http\Controllers;

use App\Jobs\GenerateDocumentJob;
use App\Models\DocumentTemplate;
use App\Models\GeneratedDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpWord\TemplateProcessor;

class DocController extends Controller
{
    public function index()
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

    public function uploadTemplate(Request $request)
    {
        $request->validate(['template_file' => 'required|max:2048']);
        $fileName = time() . '-' . $request->file('template_file')->getClientOriginalName();

        $request->template_file->move(storage_path('app/templates'), $fileName);

        $template = DocumentTemplate::first();
        if ($template) {
            Storage::disk('template')->delete($template->file_path);
            $template->update([
                'name' => $request->template_file->getClientOriginalName(),
                'file_path' => $fileName
            ]);
        } else {
            DocumentTemplate::create([
                'name' => $request->template_file->getClientOriginalName(),
                'file_path' => $fileName
            ]);
        }

        return back()->with('success', 'Template uploaded!');
    }

    public function generate(Request $request)
    {
        $data = json_decode($request->json_payload, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            return back()->with('error', 'Invalid JSON: ' . json_last_error_msg());
        }

        $template = DocumentTemplate::latest()->first();
        if (!$template) {
            return back()->with('error', 'Please upload a template first.');
        }

        GenerateDocumentJob::dispatch($template, $data);
        return back()->with('success', "Document processed from JSON successfully!");
    }

    public function deleteTemplate()
    {
        $template = DocumentTemplate::first();
        if ($template) {
            Storage::disk('template')->delete($template->file_path);
        }
        $template->delete();

        return response()->json([
            'status' => true,
            'message' => 'Template deleted successfully!'
        ], 200);
    }

    public function delete(int $id)
    {
        $document = GeneratedDocument::where('id', $id)->first();
        Storage::disk('public')->delete($document->file_path);

        $document->delete();
        return back()->with('success', 'Document deleted successfully!');
    }
}
