<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\Item;
use Illuminate\Http\Request;

class ClaimController extends Controller
{
    public function create(Item $item)
    {
        return view('claims.create', compact('item'));
    }

    public function store(Request $request, Item $item)
    {
        $data = $request->validate([
            'claimant_name'=>'required|string',
            'contact'=>'required|string',
            'proof_description'=>'required|string',
        ]);

        $data['item_id'] = $item->id;

        Claim::create($data);

        return redirect()->route('items.show', $item)->with('success','Claim submitted. The owner will be notified.');
    }
}
