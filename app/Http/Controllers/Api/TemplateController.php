<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ResponseService;
use App\Services\TemplateService;
use Illuminate\Http\Request;

class TemplateController extends Controller
{
    public function update(Request $request, ResponseService $responseService, TemplateService $templateService)
    {
        $result = $templateService->update($request, $error, $code);

        if ($result) {
            return $responseService->successResponse('Template updated successfully.');
        } else {
            return $responseService->errorResponseWithKeyValueData([
                'data' => [
                    'error' => $error
                ]
            ], 'Unable to update template.', $code);
        }
    }
}
