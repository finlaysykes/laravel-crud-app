<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class TaskRequest extends FormRequest {
    public function rules() {
        return [
            'title' => 'required|string|max:200',
            'done' => 'boolean',
        ];
    }
}
