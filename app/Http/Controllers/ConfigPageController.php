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

class ConfigPageController extends Controller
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
    }

    public function generateDocument(Request $request)
    {
        $result = $this->docService->generate($request, $errorMessage, $code);

        if(!$result) {
            return back()->with('error', $errorMessage);
        }
        return back()->with('success', "Document processed from JSON successfully!");
    }

    public function deleteDocument(int $id)
    {
        $this->docService->deleteById($id);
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
