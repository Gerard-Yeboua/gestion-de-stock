<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreStockExitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'date_sortie' => 'required|date|before_or_equal:today',
            'type_sortie' => 'required|in:vente,perte,retour,don',
            'notes' => 'nullable|string|max:1000',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.quantite' => 'required|integer|min:1',
            'products.*.prix_unitaire' => 'required|numeric|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'date_sortie.required' => 'La date de sortie est obligatoire.',
            'date_sortie.before_or_equal' => 'La date de sortie ne peut pas être dans le futur.',
            'type_sortie.required' => 'Le type de sortie est obligatoire.',
            'type_sortie.in' => 'Type de sortie invalide.',
            'products.required' => 'Veuillez ajouter au moins un produit.',
            'products.min' => 'Veuillez ajouter au moins un produit.',
            'products.*.product_id.required' => 'Veuillez sélectionner un produit.',
            'products.*.product_id.exists' => 'Le produit sélectionné n\'existe pas.',
            'products.*.quantite.required' => 'La quantité est obligatoire.',
            'products.*.quantite.min' => 'La quantité doit être au moins 1.',
            'products.*.prix_unitaire.required' => 'Le prix unitaire est obligatoire.',
            'products.*.prix_unitaire.min' => 'Le prix unitaire doit être positif.',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            // Vérifier la disponibilité du stock pour chaque produit
            if ($this->has('products')) {
                foreach ($this->products as $index => $productData) {
                    $product = \App\Models\Product::find($productData['product_id']);
                    if ($product && !$product->hasStock($productData['quantite'])) {
                        $validator->errors()->add(
                            "products.{$index}.quantite",
                            "Stock insuffisant pour {$product->name}. Stock disponible: {$product->stock_actuel}"
                        );
                    }
                }
            }
        });
    }
}
