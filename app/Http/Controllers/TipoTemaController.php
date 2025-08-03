<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TipoTema;

class TipoTemaController extends Controller
{

    protected array $regras = [
        'des_tema' => 'required|string|max:50',
        'des_categoria' => 'required|string|max:255',
    ];

    public function index()
    { {
            $temas = TipoTema::select('idt_tema', 'des_tema', 'des_categoria')->get();

            return view('configuracoes.TipoTemaList', compact('temas'));
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('configuracoes.TipoTemaForm', [
            'tema' => new TipoTema(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate($this->regras);

        TipoTema::create($validated);

        return redirect()->route('TipoTema.index')
            ->with('success', 'Tipo de tema adicionado com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $tema = TipoTema::findOrFail($id);
        return view('configuracoes.TipoTemaForm', compact('tema'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate($this->regras);

        $tema = TipoTema::findOrFail($id);
        $tema->update($validated);

        return redirect()->route('TipoTema.index')
            ->with('success', 'Tipo de situação atualizado com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $tema = TipoTema::findOrFail($id);

        try {
            $tema->delete();
            return redirect()->route('TipoTema.index')
                ->with('success', 'Tipo de tema excluído com sucesso!');
        } catch (\Exception $e) {
            return redirect()->route('TipoTema.index')
                ->with('error', 'Erro ao excluir tipo de tema: ' . $e->getMessage());
        }
    }
}
