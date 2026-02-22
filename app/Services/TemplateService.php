<?php

namespace App\Services;

use App\Models\DocumentTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use function PHPUnit\Framework\isInstanceOf;

class TemplateService
{
    public function update(Request $request, &$error = null, &$code = null)
    {
        try {
            $request->validate(['template_file' => 'required|file|max:2048']);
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
        } catch (\Exception $exception) {

            $error = $exception->getMessage();
            $code = $exception->getCode();
            if (isInstanceOf(ValidationException::class)) {
                $code = 400;
            }
            return false;
        }
        return true;
    }

    public function delete(ResponseService $responseService)
    {
        $template = DocumentTemplate::first();
        if ($template) {
            Storage::disk('template')->delete($template->file_path);
        }
        $template->delete();

        return $responseService->successResponse('Template deleted successfully!');
    }
}