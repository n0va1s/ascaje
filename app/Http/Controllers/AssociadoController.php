<?php

namespace App\Http\Controllers;

use App\Models\Pessoa;
use App\Models\Associado;
use App\Models\Diretor;
use App\Models\User; // Se você precisar relacionar com usuários
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule; // Para validação de unicidade

class AssociadoController extends Controller
{
    /**
     * Regras de validação para Pessoa, associado e Diretor.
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

        // Regras para associado
        'associado.dat_associacao' => 'nullable|date',
        'associado.num_cpf_cnpj' => 'required|string|max:14', // Unique validation will be conditional
        'associado.des_endereco' => 'required|string|max:255',
        'associado.num_endereco' => 'nullable|string|max:255',
        'associado.num_caixa_postal' => 'nullable|string|max:255',
        'associado.nom_chacara' => 'nullable|string|max:255',
        'associado.tip_entrada' => 'nullable|string|max:255',
        'associado.qtd_menores_18' => 'nullable|integer|min:0',
        'associado.qtd_maiores_18' => 'nullable|integer|min:0',
        'associado.qtd_idosos' => 'nullable|integer|min:0',
        'associado.qtd_transporte_escolar' => 'nullable|integer|min:0',
        'associado.qtd_transporte_publico' => 'nullable|integer|min:0',
        'associado.qtd_veiculos' => 'nullable|integer|min:0',
        'associado.qtd_gatos' => 'nullable|integer|min:0',
        'associado.qtd_caes' => 'nullable|integer|min:0',
        'associado.ind_producao' => 'boolean',
        'associado.tip_producao' => 'nullable|string|max:50|in:consumo,comercial',
        'associado.des_producao' => 'nullable|string|max:255',
    ];

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->query('search');

        $pessoas = Pessoa::with(['associado', 'usuario'])
            ->has('associado') // somente associados
            ->when($search, function ($query, $search) {
                $query->where('nom_pessoa', 'like', '%' . $search . '%')
                    ->orWhere('eml_pessoa', 'like', '%' . $search . '%')
                    ->orWhereHas('associado', function ($q) use ($search) {
                        $q->where('des_endereco', 'like', '%' . $search . '%')
                            ->orWhere('nom_chacara', 'like', '%' . $search . '%');
                    });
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
        $associado = new Associado();
        $users = User::orderBy('name')->get(); // Para o campo idt_usuario

        return view('associado.form', compact('pessoa', 'associado', 'users'));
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

            // 2. Criar associado, vinculando à Pessoa recém-criada
            $sensoData = array_merge($validated['associado'], ['idt_pessoa' => $pessoa->idt_pessoa]);
            associado::create($sensoData);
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
        $pessoa->load(['associado', 'usuario']);
        return view('associado.form', compact('pessoa'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pessoa $pessoa)
    {
        // Eager load related data for the form
        $pessoa->load(['associado', 'usuario']);
        $associado = $pessoa->associado ?? new associado(['idt_pessoa' => $pessoa->idt_pessoa]);
        $users = User::orderBy('name')->get();

        return view('associado.form', compact('pessoa', 'associado', 'users'));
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

            // 2. Atualizar ou Criar associado (se já não existir)
            $sensoData = array_merge($validated['associado'], ['idt_pessoa' => $pessoa->idt_pessoa]);
            $pessoa->associado()->updateOrCreate(['idt_pessoa' => $pessoa->idt_pessoa], $sensoData);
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
                // Devido ao onDelete('cascade') nas migrações, associado e Diretor serão excluídos automaticamente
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
