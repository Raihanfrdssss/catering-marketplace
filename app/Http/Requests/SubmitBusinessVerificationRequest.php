<?php

namespace App\Http\Requests;

class SubmitBusinessVerificationRequest extends BusinessVerificationRequest
{
    public function rules(): array
    {
        $extensions = implode(',', config('kami.business_documents.extensions'));

        return parent::rules() + [
            'document' => ['nullable', 'file', 'mimes:'.$extensions, 'extensions:'.$extensions, 'max:'.config('kami.business_documents.max_kilobytes')],
        ];
    }
}
