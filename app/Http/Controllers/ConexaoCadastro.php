<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Produto;
use App\Models\Compra;
use App\Models\Sugestao;
use App\Models\Visita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class ConexaoCadastro extends Controller{

    public function vitrine(){
        return view('vitrine');
    }

    public function login(){
        return view('login');
    }

    public function pagCadastro(){
        return view('cadastro_cliente');
    }


    public function dashboard(){
       $estatisticas = [
            'produtos_ativos' => Produto::where('estoque', '>', 0)->count(),
            'aprovacoes' => Sugestao::where('status', 'pendente')->count(),
            'vendas' => Compra::where('created_at', '>=', now()->subDays(30))->count(),
            'visitas' => Visita::where('created_at', '>=', now()->subDays(30))->count(),
        ];

        $atividades = collect();

        foreach (Compra::latest()->take(5)->get() as $compra){
            $atividades->push([
                'icone' => 'shopping-cart',
                'alerta' => false,
                'titulo' => 'Novo pedido recebido',
                'texto' => 'Pedido #'.$compra->id.' de '.$compra->nome.' - R$ '.number_format($compra->total, 2, ',', '.'),
                'quando' => $compra->created_at,
            ]);
        }

        foreach (Sugestao::where('status', 'pendente')->latest()->take(5)->get() as $sugestao){
            $atividades->push([
                'icone' => 'triangle-alert',
                'alerta' => true,
                'titulo' => 'Aprovação pendente',
                'texto' => 'A sugestão #'.$sugestao->id.' aguarda sua revisão.',
                'quando' => $sugestao->created_at,
            ]);
        }

        $baixoEstoque = Produto::where('estoque', '<=', 3)
            ->whereNotNull('updated_at')
            ->latest('updated_at')
            ->take(5)
            ->get();

        foreach ($baixoEstoque as $produto){
            $atividades->push([
                'icone' => 'package',
                'alerta' => true,
                'titulo' => $produto->estoque > 0 ? 'Estoque baixo' : 'Produto sem estoque',
                'texto' => '"'.$produto->nome_produto.'" tem '.$produto->estoque.' unidade(s).',
                'quando' => $produto->updated_at,
            ]);
        }

        $atividades = $atividades->sortByDesc('quando')->take(6)->values();

        return view('dashboard', compact('estatisticas', 'atividades'));
    }

    public function produtos(Request $request){
        $busca = $request->query('busca');
        $busca = is_string($busca) ? trim($busca) : '';

        $categoria = $request->query('categoria');
        $categoria = is_string($categoria) ? $categoria : '';

        $produtos = Produto::query()
            ->when($busca !== '', fn ($q) => $q->where('nome_produto', 'like', "%{$busca}%"))
            ->when($categoria !== '', fn ($q) => $q->where('categoria', $categoria))
            ->orderByDesc('idproduto')
            ->paginate(10)
            ->withQueryString();

        return view('produtos', compact('produtos', 'busca', 'categoria'));
    }

    public function cadProduto(){
        return view('cadastro_produtos');
    }

    public function tela_produto(){

    }


    public function cadastrarCliente(Request $request){

        $request->merge([
        'cpf' => preg_replace('/\D/', '', $request->input('cpf', '')),
        'telefone' => preg_replace('/\D/', '', $request->input('telefone', '')),
        ]);

        $dados = $request->validate([
            'nome' => 'required|string|max:255',
            'email' => 'required|email|unique:clientes,email',
            'telefone' => 'required|digits_between:10,11',
            'cpf' => 'required|digits:11|unique:clientes,cpf',
            'senha' => 'required|string|min:8|confirmed',
        ]);

        Cliente::create([
            'nome' => $dados['nome'],
            'email' => $dados['email'],
            'telefone' => $dados['telefone'],
            'cpf' => $dados['cpf'],
            'senha' => Hash::make($dados['senha']),
        ]);

        return redirect('/')->with('Sucesso', 'Cadastro realizado com sucesso!!!');
    }

    public function entrar(Request $request){

        $dados = $request->validate([
            'email' => 'required|email',
            'senha' => 'Required|string'
        ]);

        if(Auth::attempt(['email' => $dados['email'], 'password' => $dados['senha']])){
            $request->session()->regenerate();

            if (Auth::user()->adm === 'S'){
                return redirect()->intended(route('adm.dashboard'));
            }

            return redirect()->intended(route('vitrine'));
        }

        return back()
            ->withErrors(['email' => 'Email ou senha inválidos.'])
            ->onlyInput('email');

    }

    public function prodVitrine(){

        $ehAdmin = Auth::check() && Auth::user()->adm === 'S';

        if (! $ehAdmin && ! session()->has('visita_registrada')){
            Visita::create(['pagina' => 'vitrine']);
            session(['visita_registrada' => true]);
        }

        $produtos = Produto::with('imagens')
            ->where('destaque', true)
            ->orderByDesc('idproduto')
            ->take(8)
            ->get();

        return view('vitrine', compact('produtos'));
    }

    public function tela_pesquisa(Request $request){

        $termo = trim($request->query('pesquisa', ''));

        $query = Produto::with('imagens');

        if ($termo !== ''){
            $query->where(function ($pesquisa) use ($termo){
                $pesquisa->where('nome_produto', 'like', "%{$termo}%")
                ->orWhere('desc_produto', 'like', "%{$termo}%")
                ->orWhere('cor', 'like', "%{$termo}%");
            });
        }

        $categorias = (array) $request->query('categoria', []);

        if (!empty($categorias)){
            $query->whereIn('categoria', $categorias);
        }

        $tamanhos = (array) $request->query('tamanho', []);

        if (!empty($tamanhos)){
            $query->where(function($q) use ($tamanhos){
                foreach ($tamanhos as $tamanho){
                    $q->orWhereRaw(
                        'FIND_IN_SET(?, tamanho)',
                        [$tamanho]
                    );
                }
            });
        }

        $cores = (array) $request->query('cor', []);

        if (!empty($cores)){
            $query->where(function ($q) use ($cores){
                foreach ($cores as $cor){
                    $q->orWhereRaw(
                        'FIND_IN_SET(?, cor)',
                        [$cor]
                    );
                }
            });
        }

        if ($request->filled('preco_max')){
            $query->where('preco', '<=', $request->preco_max);
        }

        if ($request->boolean('estoque')){
            $query->where('estoque', '>', 0);
        }

        switch ($request->query('ordenar')){
            case 'menor_preco':
                $query->orderBy('preco', 'asc');
                break;
            case 'maior_preco':
                $query->orderBy('preco', 'desc');
                break;
            case'recentes':
                $query->orderByDesc('idproduto');
                break;
            default:
                $query->orderByDesc('idproduto');
                break;
        }

        $produtos = $query
            ->paginate(8)
            ->withQueryString();

        $precoMaximo = (int) ceil(Produto::max('preco') ?? 0);

        return view('tela_pesquisa', compact('produtos', 'termo', 'precoMaximo'));
    }

    public function sair(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

}

