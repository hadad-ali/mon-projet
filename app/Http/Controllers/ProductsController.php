<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductsController extends Controller
{
    public function afficherList()
    {
        // recuperer data bd
        $prods = Product::all();

        // envoyer data à la vue
        return view('products.list',
            compact('prods'));
    }

    public function afficherDetail($id)
    {
        $p = Product::findOrFail($id);

        return view('products.detail', compact('p'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $req)
    {
        // recuperer data form
        // creer un nouveau produit dans la BD
        Product::create([
            'title' => $req->input('tt'),
            'price' => $req->input('pp'),
        ]);

        return redirect('/products')
            ->with('success', 'Le produit ajouté avec succès !');
    }

    // afficher le formulaire de modification
    public function edit($id)
    {
        $prod = Product::findOrFail($id);

        return view('products.edit', compact('prod'));
    }

    public function update(Request $req, $id)
    {
        // 3 donné inputs: titre , prix , id
        // $id = $r->input("id");

        $p = Product::findOrFail($id);
        $p->update([
            'title' => $req->input('tt'),
            'price' => $req->pp,
        ]);

        return redirect('/products')
            ->with('success', 'Le produit <b>'.$p->title.'</b> modifié avec succès !');

    }

    public function supprimer($id)
    {
        $p = Product::findOrFail($id);
        $p->delete();

        return redirect('/products')
            ->with('success', 'Le produit <b>'.$p->title.'</b> supprimé avec succès !');

    }
}
