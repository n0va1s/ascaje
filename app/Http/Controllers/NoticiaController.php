<?php

namespace App\Http\Controllers;

use App\Models\Noticia;
use App\Models\TipoTema;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class NoticiaController extends Controller
{
    // Regras de validação para Noticia
    protected array $regras = [
        'idt_tema' => 'required|integer|exists:tipo_tema,idt_tema',
        'des_titulo' => 'required|string|max:255',
        'txt_mensagem' => 'required|string',
        'dat_noticia' => 'required|date',
    ];

    public function index(Request $request): View
    {
        $search = $request->query('search');

        $noticias = Noticia::with('tema')
            ->when($search, function ($query, $search) {
                return $query->search($search); //Noticia->scopeSearch
            })
            ->orderBy('dat_noticia', 'desc')
            ->paginate(10);

        return view('noticia.list', compact('noticias', 'search'));
    }

    public function create()
    {
        // Precisamos dos temas para o select no formulário
        $temas = TipoTema::orderBy('des_tema')->get();
        return view('noticia.form', [
            'noticia' => new Noticia(),
            'temas' => $temas,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->regras);

        Noticia::create($validated);

        return redirect()->route('noticia.index')
            ->with('success', 'Notícia criada com sucesso!');
    }

    public function edit($id)
    {
        $noticia = Noticia::with('tema')->findOrFail($id);
        $temas = TipoTema::orderBy('des_tema')->get();
        return view('noticia.form', compact('noticia', 'temas'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate($this->regras);
        $noticia = Noticia::findOrFail($id);
        $noticia->update($validated);

        return redirect()->route('noticia.index')
            ->with('success', 'Notícia atualizada com sucesso!');
    }

    public function destroy($id)
    {
        $noticia = Noticia::findOrFail($id);

        try {
            $noticia->delete();
            return redirect()->route('noticia.index')
                ->with('success', 'Notícia excluída com sucesso!');
        } catch (\Throwable $e) {

            Log::error("Erro ao excluir notícia {$id}: " . $e->getMessage());
            return redirect()->route('noticia.index')
                ->with('error', 'Erro ao excluir a notícia. Verifique se há vínculos ou tente novamente.');
        }
    }
}
