<?php

namespace App\Http\Controllers;

use App\Models\Contato;
use App\Models\Noticia;
use App\Models\TipoTema;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $temas = TipoTema::select(
            'idt_tema',
            'des_tema',
            'des_catgoria'
        )->get();

        $noticiasRecentes = Noticia::with(['tema'])
            ->where('dat_noticia', '<=', now())
            ->orderBy('dat_noticia', 'desc')
            ->take(5)
            ->select(
                'idt_tema',
                'des_titulo',
                'txt_mensagem',
                'dat_noticia',
            )
            ->get();

        return view('welcome', compact('noticiasRecentes', 'temas'));
    }

    public function contato(Request $request)
    {
        $data = $request->validate([
            'nom_contato' => 'required|string|max:255',
            'eml_contato' => 'nullable|email|max:255',
            'tel_contato' => 'required|string|max:20',
            'txt_mensagem' => 'required|string|max:1000',
            'idt_tema' => 'required|exists:tipo_tema,idt_tema',
        ]);

        Contato::create($data);
        return redirect()->route('home')->with('message', 'Recebemos seu contato. Em breve retornaremos!');
    }
}
