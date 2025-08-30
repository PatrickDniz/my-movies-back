<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Filme;

class FilmeController extends Controller
{
    public function index()
    {
        return response()->json(Filme::all());
    }

    public function store(Request $request)
    {
        $filme = Filme::create($request->all());
        return response()->json($filme, 201);
    }

    public function show(Filme $filme)
    {
        return response()->json($filme);
    }

    public function update(Request $request, Filme $filme)
    {
        $filme->update($request->all());
        return response()->json($filme);
    }

    public function destroy(Filme $filme)
    {
        $filme->delete();
        return response()->json(null, 204);
    }
}
