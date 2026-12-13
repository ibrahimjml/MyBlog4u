<?php

namespace App\Http\Requests\App;

use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ShowListRequest extends FormRequest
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
        return [];
    }
}
