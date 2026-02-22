<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\DocumentResource;
use App\Jobs\GenerateDocumentJob;
use App\Models\DocumentTemplate;
use App\Models\GeneratedDocument;
use App\Services\DocService;
use App\Services\ResponseService;
use Illuminate\Http\Request;
use PhpParser\Comment\Doc;

class DocController extends Controller
{
    public function __construct(private DocService $docService){}

    public function getAll(ResponseService $responseService)
    {
        $generatedDocuments = $this->docService->getAll();

        return $responseService->successResponseWithResourceCollection(
            'All generated documents',
            DocumentResource::class,
            $generatedDocuments
        );
    }

    public function generate(Request $request, ResponseService $responseService)
    {
        $result = $this->docService->generate($request, $errorMessage, $code);

        if(!$result){
            return $responseService->errorResponseWithKeyValueData([
                'message' => $errorMessage
            ], code: $code);
        }
        return $responseService->successResponse("Document processed from JSON successfully!");
    }
}
