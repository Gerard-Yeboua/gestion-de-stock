<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && (auth()->user()->isAdmin() || auth()->user()->isGestionnaire());
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:200',
            'code_barre' => 'nullable|string|max:50|unique:products,code_barre',
            'description' => 'nullable|string',
            'prix_achat' => 'required|numeric|min:0',
            'prix_vente' => 'required|numeric|min:0|gt:prix_achat',
            'stock_actuel' => 'required|integer|min:0',
            'stock_minimum' => 'required|integer|min:0',
            'unite' => 'required|string|max:20',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ];
    }

    /**
     * Get custom error messages
     */
    public function messages(): array
    {
        return [
            'category_id.required' => 'Veuillez sélectionner une catégorie.',
            'category_id.exists' => 'La catégorie sélectionnée n\'existe pas.',
            'name.required' => 'Le nom du produit est obligatoire.',
            'name.max' => 'Le nom ne peut pas dépasser 200 caractères.',
            'code_barre.unique' => 'Ce code-barres existe déjà.',
            'prix_achat.required' => 'Le prix d\'achat est obligatoire.',
            'prix_achat.min' => 'Le prix d\'achat doit être positif.',
            'prix_vente.required' => 'Le prix de vente est obligatoire.',
            'prix_vente.gt' => 'Le prix de vente doit être supérieur au prix d\'achat.',
            'stock_actuel.required' => 'Le stock actuel est obligatoire.',
            'stock_actuel.min' => 'Le stock ne peut pas être négatif.',
            'stock_minimum.required' => 'Le stock minimum est obligatoire.',
            'unite.required' => 'L\'unité de mesure est obligatoire.',
            'image.image' => 'Le fichier doit être une image.',
            'image.mimes' => 'L\'image doit être au format jpeg, png, jpg ou gif.',
            'image.max' => 'L\'image ne peut pas dépasser 2MB.',
        ];
    }

    /**
     * Get custom attribute names
     */
    public function attributes(): array
    {
        return [
            'category_id' => 'catégorie',
            'name' => 'nom',
            'code_barre' => 'code-barres',
            'prix_achat' => 'prix d\'achat',
            'prix_vente' => 'prix de vente',
            'stock_actuel' => 'stock actuel',
            'stock_minimum' => 'stock minimum',
            'unite' => 'unité',
        ];
    }
}
