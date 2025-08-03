<?php

namespace App\Http\Controllers;

use App\Models\Pessoa;
use App\Models\Senso;
use App\Models\Diretor;
use App\Models\User; // Se você precisar relacionar com usuários
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule; // Para validação de unicidade

class DiretorController extends Controller
{
    /**
     * Regras de validação para Pessoa, Senso e Diretor.
     * Os campos são agrupados para facilitar a leitura.
     */
    protected array $rules = [
        // Regras para Pessoa
        'pessoa.nom_pessoa' => 'required|string|max:255',
        'pessoa.nom_apelido' => 'nullable|string|max:255',
        'pessoa.tel_pessoa' => 'nullable|string|max:20',
        'pessoa.dat_nascimento' => 'required|date',
        'pessoa.des_endereco' => 'nullable|string|max:255',
        'pessoa.eml_pessoa' => 'required|email|max:255', // Unique validation will be conditional
        'pessoa.tip_genero' => 'nullable|string|max:1|in:M,F,O', // M, F, Outro
        'pessoa.med_foto' => 'nullable|string|max:255', // Assuming string path for now
        'pessoa.ind_consentimento' => 'boolean',
        'pessoa.ind_inadimplente' => 'boolean',
        'pessoa.idt_parceiro' => 'nullable|exists:pessoa,idt_pessoa', // Self-referencing

        // Regras para Diretor
        'diretor.dat_inicio' => 'nullable|date', // Nullable for optional director info
        'diretor.dat_termino' => 'nullable|date|after_or_equal:diretor.dat_inicio',
        'diretor.med_ata_posse' => 'nullable|string|max:255', // Assuming string path for now
    ];

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->query('search');

        $pessoas = Pessoa::with(['diretor', 'usuario'])
            ->has('diretor') // somente diretores
            ->when($search, function ($query, $search) {
                $query->where('nom_pessoa', 'like', '%' . $search . '%')
                    ->orWhere('eml_pessoa', 'like', '%' . $search . '%');
            })
            ->orderBy('nom_pessoa')
            ->paginate(10);

        return view('associado.list', compact('pessoas', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $pessoa = new Pessoa();
        $diretor = new Diretor();
        $users = User::orderBy('name')->get(); // Para o campo idt_usuario

        return view('associado.form', compact('pessoa', 'diretor', 'users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Ajustar regras de unicidade para criação
        $rules = $this->rules;
        $rules['pessoa.eml_pessoa'] .= '|unique:pessoa,eml_pessoa';
        $rules['pessoa.num_cpf_cnpj'] .= '|unique:pessoa,num_cpf_cnpj';

        $validated = $request->validate($rules);

        DB::transaction(function () use ($validated, $request) {
            // 1. Criar Pessoa
            $pessoa = Pessoa::create($validated['pessoa']);

            // 3. Criar Diretor, vinculando à Pessoa recém-criada (se houver dados)
            if (isset($validated['diretor']) && !empty(array_filter($validated['diretor']))) {
                $diretorData = array_merge($validated['diretor'], ['idt_pessoa' => $pessoa->idt_pessoa]);
                Diretor::create($diretorData);
            }
        });

        return redirect()->route('pessoa.index')
            ->with('success', 'Pessoa e dados relacionados criados com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Pessoa $pessoa)
    {
        // Eager load related data for display
        $pessoa->load(['diretor', 'usuario']);
        return view('diretor.form', compact('pessoa'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pessoa $pessoa)
    {
        // Eager load related data for the form
        $pessoa->load(['diretor', 'usuario']);
        $diretor = $pessoa->diretor ?? new Diretor(['idt_pessoa' => $pessoa->idt_pessoa]);
        $users = User::orderBy('name')->get();

        return view('associado.form', compact('pessoa', 'diretor', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pessoa $pessoa)
    {
        // Ajustar regras de unicidade para atualização (ignorando o registro atual)
        $rules = $this->rules;
        $rules['pessoa.eml_pessoa'] = [
            'required',
            'email',
            'max:255',
            Rule::unique('pessoa', 'eml_pessoa')->ignore($pessoa->idt_pessoa, 'idt_pessoa'),
        ];
        $rules['pessoa.num_cpf_cnpj'] = [
            'required',
            'string',
            'max:14',
            Rule::unique('pessoa', 'num_cpf_cnpj')->ignore($pessoa->idt_pessoa, 'idt_pessoa'),
        ];

        $validated = $request->validate($rules);

        DB::transaction(function () use ($validated, $pessoa, $request) {
            // 1. Atualizar Pessoa
            $pessoa->update($validated['pessoa']);

            // 3. Atualizar ou Criar Diretor (se já não existir e houver dados)
            if (isset($validated['diretor']) && !empty(array_filter($validated['diretor']))) {
                $diretorData = array_merge($validated['diretor'], ['idt_pessoa' => $pessoa->idt_pessoa]);
                $pessoa->diretor()->updateOrCreate(['idt_pessoa' => $pessoa->idt_pessoa], $diretorData);
            } else {
                // Se não houver dados de diretor no request, e um diretor existir, você pode excluí-lo.
                // Isso depende da sua regra de negócio. Se diretor é opcional e pode ser removido.
                if ($pessoa->diretor) {
                    $pessoa->diretor->delete();
                }
            }
        });

        return redirect()->route('pessoa.index')
            ->with('success', 'Pessoa e dados relacionados atualizados com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pessoa $pessoa)
    {
        DB::transaction(function () use ($pessoa) {
            try {
                // Devido ao onDelete('cascade') nas migrações, Senso e Diretor serão excluídos automaticamente
                // ao excluir a Pessoa.
                $pessoa->delete();
            } catch (\Throwable $e) {
                Log::error("Erro ao excluir pessoa {$pessoa->idt_pessoa}: " . $e->getMessage());
                return redirect()->route('pessoa.index')
                    ->with('error', 'Erro ao excluir a pessoa. Verifique se há vínculos ou tente novamente.');
            }
        });

        return redirect()->route('pessoa.index')
            ->with('success', 'Pessoa e dados relacionados excluídos com sucesso!');
    }
}
