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
        $docs = GeneratedDocument::orderBy('created_at', 'desc')->paginate(2);
        $data = $docs->links()->getData();
        return [
            'docs' => $docs,
            'data' => $data
        ];
    }

    public function getTemplateSettingPage()
    {
        $docs = GeneratedDocument::orderBy('created_at', 'desc')->with('documentTemplate')->paginate(9);
        $template = DocumentTemplate::first();

        $downloadedTemplate = $template ? $template->name : null;
        $downloadedTemplateUrl = $template ? Storage::disk('template')->url($template->file_path) : null;

        $data = $docs->links()->getData();

        $elements = $data['elements'];
        $paginatorData = $data['paginator'];
        $currentPage = $paginatorData->currentPage();
        $lastPage = $paginatorData->lastPage();

        $nextButtonUrl = route('dashboard', [
        'page' => $currentPage + 1]);

        $prevButtonUrl = route('dashboard', [
        'page' => $currentPage - 1]);

        // 4. Pass the object and variables to the view
        return view('dashboard', compact(
            'docs',
            'downloadedTemplate',
            'downloadedTemplateUrl',
            'elements',
            'paginatorData',
            'currentPage',
            'lastPage',
            'nextButtonUrl',
            'prevButtonUrl',
        ));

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