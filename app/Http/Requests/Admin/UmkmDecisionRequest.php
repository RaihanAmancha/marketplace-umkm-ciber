<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UmkmDecisionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('approve', $this->route('profile'));
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        // Approval notes are optional when approving but mandatory when
        // rejecting or requesting a revision so the UMKM knows what to fix.
        $requiresNotes = ! $this->routeIs('admin.umkm.approve');

        return [
            'notes' => [$requiresNotes ? 'required' : 'nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return ['notes' => 'catatan'];
    }
}
