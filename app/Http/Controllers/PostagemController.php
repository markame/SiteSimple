<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Postagem;

class PostagemController extends Controller
{
    //

    public function index()
    {
        $postagens = Postagem::latest()->get();

        return view('index', compact('postagens'));
    }

    public function create()
    {
        $postagens = Postagem::latest()->get();

        return view('pages.create', compact('postagens'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'texto'  => 'required|string',
            'autor'  => 'required|string|max:255',
            'ativo'  => 'required|boolean',
            'imagem' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $dados = $request->only([
            'titulo',
            'texto',
            'autor',
            'ativo',
        ]);

        if ($request->hasFile('imagem')) {
            $dados['imagem'] = $request->file('imagem')->store('postagens', 'public');
        }

        Postagem::create($dados);

        return redirect()
            ->route('postagens.create')
            ->with('success', 'Postagem criada com sucesso!');
    }
    public function update(Request $request, Postagem $postagem)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'texto'  => 'required|string',
            'autor'  => 'required|string|max:255',
            'ativo'  => 'required|boolean',
            'imagem' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $dados = $request->only([
            'titulo',
            'texto',
            'autor',
            'ativo',
        ]);

        if ($request->hasFile('imagem')) {
            if ($postagem->imagem) {
                Storage::disk('public')->delete($postagem->imagem);
            }

            $dados['imagem'] = $request->file('imagem')->store('postagens', 'public');
        }

        $postagem->update($dados);

        return redirect()
            ->route('postagens.create')
            ->with('success', 'Postagem atualizada com sucesso!');
    }

    public function destroy(Postagem $postagem)
    {
        if ($postagem->imagem) {
            Storage::disk('public')->delete($postagem->imagem);
        }

        $postagem->delete();

        return redirect()
            ->route('postagens.create')
            ->with('success', 'Postagem excluída com sucesso!');
    }
}
