<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class PaymentProofRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $bank = config('ruwah.payments.bank_transfer');

        return [
            'proof' => [
                'required',
                'file',
                'max:'.$bank['max_proof_kb'],
                'mimetypes:'.implode(',', $bank['allowed_mimes']),
                'extensions:'.implode(',', $bank['allowed_extensions']),
            ],
        ];
    }

    /**
     * Server-side content check on top of the extension/MIME rules.
     */
    public function after(): array
    {
        return [
            function (Validator $validator) {
                $file = $this->file('proof');

                if (! $file || ! $file->isValid()) {
                    return;
                }

                $bank = config('ruwah.payments.bank_transfer');
                $mime = (string) $file->getMimeType();
                $extension = strtolower((string) $file->getClientOriginalExtension());

                if (! in_array($mime, $bank['allowed_mimes'], true)) {
                    $validator->errors()->add('proof', 'Upload a JPEG, PNG or WebP image of your payment receipt.');
                }

                if (! in_array($extension, $bank['allowed_extensions'], true)) {
                    $validator->errors()->add('proof', 'Upload a JPEG, PNG or WebP image of your payment receipt.');
                }
            },
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'proof.required' => 'Attach a screenshot or photo of your payment receipt.',
            'proof.max' => 'The receipt image must be 5 MB or smaller.',
            'proof.mimetypes' => 'Upload a JPEG, PNG or WebP image of your payment receipt.',
            'proof.extensions' => 'Upload a JPEG, PNG or WebP image of your payment receipt.',
        ];
    }
}
