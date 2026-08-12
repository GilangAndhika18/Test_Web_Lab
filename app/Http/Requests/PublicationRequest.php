<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PublicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title'            => 'required|string|max:255',
            'abstract'         => 'nullable|string',
            'publication_type' => 'required|string|max:100', // e.g. Jurnal, Konferensi, Buku
            'journal_or_conference_name'     => 'nullable|string|max:255',
            'publication_year' => 'required|digits:4|integer|min:1900|max:' . (date('Y') + 1),
            'doi'              => 'nullable|string|max:255',
            'paper_url'              => 'nullable|url|max:255',
            'file'             => 'nullable|file|mimes:pdf|max:10240', // Max 10MB
            'members'          => 'nullable|array',
            'members.*'        => 'exists:members,id',
        ];
    }
}