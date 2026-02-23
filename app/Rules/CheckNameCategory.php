<?php

namespace App\Rules;

use App\Models\Category;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Auth;

class CheckNameCategory implements ValidationRule
{
    public $id;
    public $categoryId = null;
    public function __construct($id, $categoryId = null)
    {
        $this->id = $id;
        $this->categoryId = $categoryId;
    }
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $category = Category::where("user_id", $this->id)->where("name", $value);
        if ($this->categoryId != null) {
            $category->whereNotIn("id", [$this->categoryId]);
        }
        if ($category->exists()) {
            $fail("Name was exists");
        }
    }
}
