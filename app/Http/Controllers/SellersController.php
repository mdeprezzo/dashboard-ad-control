<?php

namespace App\Http\Controllers;

use App\Models\Seller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;

class SellersController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sellers = Seller::withCount('items')->paginate(20)->withQueryString();

        return Inertia::render('Sellers/Index', [
            'sellers' => $sellers
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Seller $seller)
    {
        return Inertia::render('Sellers/Show', [
            'seller' => $seller,
            'items' => $seller->items()->paginate(20)->withQueryString()
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Seller $seller)
    {
        $seller->delete();

        return back();
    }

    public function selectItems(Request $request): JsonResponse
    {
        $sellers = Seller::filters($request->all())->paginate(20);

        return response()->json($sellers);
    }
}
