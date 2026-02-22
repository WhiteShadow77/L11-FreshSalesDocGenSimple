<?php

namespace App\Http\Controllers;

use App\Jobs\GenerateDocumentJob;
use App\Models\DocumentTemplate;
use App\Models\GeneratedDocument;
use App\Services\AuthService;
use App\Services\DocService;
use App\Services\ResponseService;
use App\Services\TemplateService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use PhpOffice\PhpWord\TemplateProcessor;

class DocController extends Controller
{
    public function __construct(private DocService $docService){}
    public function index()
    {
        return $this->docService->getTemplateSettingPage();
    }

    public function uploadTemplate(Request $request, TemplateService $templateService)
    {
        $result = $templateService->update($request, $error, $code);

        if($result) {
            return back()->with('success', 'Template uploaded!');
        }
        throw ValidationException::withMessages([
            'template_file' => [$error],
        ]);
        //return back()->withException('template_file', 'Something went wrong!');
    }

    public function generate(Request $request)
    {
        $result = $this->docService->generate($request, $errorMessage, $code);

        if(!$result) {
            return back()->with('error', $errorMessage);
        }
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

    public function generateToken(AuthService $authService, ResponseService $responseService)
    {
        return $responseService->successResponseWithKeyValueData([
            'data' => [
                'token_type' => 'Bearer',
                'token' => $authService->generateToken()
            ],
        ], 'Token generated successfully!');
    }
}
