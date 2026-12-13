<?php

namespace App\Http\Requests\App;

use App\DTOs\User\ProfileListsDTO;
use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ProfileListsRequest extends FormRequest
{
    public function authorize(): bool
    {
        $author = $this->route('user');
        $viewer = $this->user();

        return $author instanceof User
            && $viewer !== null
            && $author->isProfileVisibleTo($viewer);
    }

    protected function failedAuthorization(): void
    {
        abort(404);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'perpage' => ['sometimes', 'integer', 'min:1', 'max:50'],
            ProfileListsDTO::PAGE_NAME => ['sometimes', 'integer', 'min:1'],
        ];
    }
}
