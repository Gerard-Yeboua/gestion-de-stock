<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreStockEntryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && (auth()->user()->isAdmin() || auth()->user()->isGestionnaire());
    }

    public function rules(): array
    {
        return [
            'supplier_id' => 'required|exists:suppliers,id',
            'date_entree' => 'required|date|before_or_equal:today',
            'notes' => 'nullable|string|max:1000',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.quantite' => 'required|integer|min:1',
            'products.*.prix_unitaire' => 'required|numeric|min:0',
            'products.*.date_expiration' => 'nullable|date|after:today',
        ];
    }

    public function messages(): array
    {
        return [
            'supplier_id.required' => 'Veuillez sélectionner un fournisseur.',
            'supplier_id.exists' => 'Le fournisseur sélectionné n\'existe pas.',
            'date_entree.required' => 'La date d\'entrée est obligatoire.',
            'date_entree.before_or_equal' => 'La date d\'entrée ne peut pas être dans le futur.',
            'products.required' => 'Veuillez ajouter au moins un produit.',
            'products.min' => 'Veuillez ajouter au moins un produit.',
            'products.*.product_id.required' => 'Veuillez sélectionner un produit.',
            'products.*.product_id.exists' => 'Le produit sélectionné n\'existe pas.',
            'products.*.quantite.required' => 'La quantité est obligatoire.',
            'products.*.quantite.min' => 'La quantité doit être au moins 1.',
            'products.*.prix_unitaire.required' => 'Le prix unitaire est obligatoire.',
            'products.*.prix_unitaire.min' => 'Le prix unitaire doit être positif.',
            'products.*.date_expiration.after' => 'La date d\'expiration doit être dans le futur.',
        ];
    }
}
