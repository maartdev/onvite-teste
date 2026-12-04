@extends('layouts.app')

@section('titulo', 'Pagamento')
@section('sem_categorias', true)


@section('pagina_css')
    @vite('resources/css/pagamentos.css')
@endsection

@section('conteudo')
<div class="pagamento-container">

  <nav class="etapas" aria-label="Etapas da compra">
    <div class="etapa ativa" data-etapa="1"><div class="num">1</div><div class="nome">Dados da Entrega</div></div>
    <div class="linha"></div>
    <div class="etapa" data-etapa="2"><div class="num">2</div><div class="nome">Pagamento</div></div>
    <div class="linha"></div>
    <div class="etapa" data-etapa="3"><div class="num">3</div><div class="nome">Revisão</div></div>
  </nav>

  <div class="layout">
    <div class="coluna-esq">

      <!-- ETAPA 1: ENTREGA -->
      <section class="card painel ativo" id="painel-1">
        <div class="titulo-secao">
          <svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 22s7-6.2 7-12a7 7 0 1 0-14 0c0 5.8 7 12 7 12z"/><circle cx="12" cy="10" r="2.6"/></svg>
          <div>
            <h2>Dados de entrega</h2>
            <p>Defina o local para receber sua compra</p>
          </div>
        </div>

        <form class="grid" id="form-entrega" onsubmit="return false;">
          <div class="campo full">
            <label for="nome">Nome completo</label>
            <input id="nome" type="text" value="{{ old('nome') }}" placeholder="Digite seu nome completo" required>
          </div>
          <div class="campo">
            <label for="email">E-mail</label>
            <input id="email" type="email" value="{{ old('email') }}" placeholder="seu@email.com" required>
          </div>
          <div class="campo">
            <label for="telefone">Telefone</label>
            <input id="telefone" type="tel" value="{{ old('telefone') }}" placeholder="(00) 00000-0000" required>
          </div>
          <div class="campo">
            <label for="cep">CEP
              <a href="https://buscacepinter.correios.com.br/app/endereco/index.php" target="_blank" rel="noopener">Não sei meu CEP</a>
            </label>
            <input id="cep" type="text" value="{{ old('cep') }}" placeholder="00000-000" inputmode="numeric" maxlength="9" pattern="\d{5}-\d{3}" title="Digite o CEP no formato 00000-000" autocomplete="postal-code" required>
            <small id="cep-aviso" class="cep-aviso" role="status" hidden></small>
          </div>
          <div class="campo">
            <label for="estado">Estado</label>
            <select id="estado" data-antigo="{{ old('estado') }}" required><option value="">Selecione seu estado</option></select>
          </div>
          <div class="campo">
            <label for="cidade">Cidade</label>
            <select id="cidade" data-antigo="{{ old('cidade') }}" required><option value="">Selecione sua cidade</option></select>
          </div>
          <div class="campo">
            <label for="rua">Rua</label>
            <input id="rua" type="text" value="{{ old('rua') }}" placeholder="Digite o nome da rua" required>
          </div>
          <div class="campo">
            <label for="numero">Número</label>
            <input id="numero" type="text" value="{{ old('numero') }}" placeholder="123" required>
          </div>
          <div class="campo">
            <label for="complemento">Complemento (opcional)</label>
            <input id="complemento" type="text" value="{{ old('complemento') }}" placeholder="Apartamento, bloco, etc.">
          </div>
          <div class="campo full">
            <label for="bairro">Bairro</label>
            <input id="bairro" type="text" value="{{ old('bairro') }}" placeholder="Digite seu bairro" required>
          </div>
        </form>
      </section>

      <!-- ETAPA 2: PAGAMENTO -->
      <section class="card painel" id="painel-2">
        <div class="titulo-secao">
          <svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20"/></svg>
          <div>
            <h2>Forma de Pagamento</h2>
            <p>Seus dados e pagamento estão protegidos.</p>
          </div>
        </div>

        <div class="pagamentos">
          <label class="opcao"><input type="radio" name="pagamento" value="Cartão de crédito" @checked(old('pagamento') === 'Cartão de crédito')> Cartão de crédito</label>
          <label class="opcao"><input type="radio" name="pagamento" value="Pix" @checked(old('pagamento') === 'Pix')> Pix</label>
          <label class="opcao"><input type="radio" name="pagamento" value="Boleto Bancário" @checked(old('pagamento') === 'Boleto Bancário')> Boleto Bancário</label>
          <label class="opcao"><input type="radio" name="pagamento" value="Nanacash" @checked(old('pagamento') === 'Nanacash')> Nanacash</label>
        </div>

        <form class="grid detalhe-pgto" id="det-cartao" hidden onsubmit="return false;">
          <div class="campo full"><label for="cartao">Número do cartão</label><input id="cartao" type="text" inputmode="numeric" placeholder="0000 0000 0000 0000"></div>
          <div class="campo full"><label for="titular">Nome impresso no cartão</label><input id="titular" type="text" placeholder="Como está no cartão"></div>
          <div class="campo"><label for="validade">Validade</label><input id="validade" type="text" placeholder="MM/AA"></div>
          <div class="campo"><label for="cvv">CVV</label><input id="cvv" type="text" inputmode="numeric" maxlength="4" placeholder="123"></div>
        </form>
        <p class="detalhe-pgto aviso" id="det-outros" hidden></p>
      </section>

      <!-- ETAPA 3: REVISÃO -->
      <section class="card painel" id="painel-3">
        <div class="titulo-secao">
          <svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>
          <div>
            <h2>Revise seu pedido</h2>
            <p>Confira os dados antes de finalizar a compra.</p>
          </div>
        </div>

        <dl class="revisao">
          <div class="bloco">
            <dt>Entrega <button type="button" class="editar" data-ir="1">Alterar</button></dt>
            <dd id="rev-entrega"></dd>
          </div>
          <div class="bloco">
            <dt>Pagamento <button type="button" class="editar" data-ir="2">Alterar</button></dt>
            <dd id="rev-pagamento"></dd>
          </div>
        </dl>
      </section>

      <p class="erro" id="erro" role="alert" @if (! $errors->any()) hidden @endif>{{ $errors->first() }}</p>
    </div>

    <aside class="card resumo">
      <h3>Resumo do pedido</h3>

      @foreach ($itens as $item)
        @php
          $foto = $item->produto->imagens->firstwhere('principal', true) ?? $item->produto->imagens->first();
        @endphp

        <div class="produto">
            <div class="img">
                @if ($foto)
                    <img src="{{ asset('storage/'.$foto->caminho) }}" alt="{{ $item->produto->nome_produto }}">
                @endif
            </div>

            <div class="info">
                <h4>{{ $item->produto->nome_produto }}</h4>
                <p>
                    Tamanho: {{ $item->tamanho }}
                    @if ($item->cor)
                        . Cor: {{ str_replace('-', ' ', $item->cor) }}
                    @endif
                </p>
                <p>Quantidade: {{ $item->quantidade }}</p>
                <p>R$ {{ number_format($item->subtotal, 2, ',', '.') }}</p>
            </div>
        </div>

      @endforeach

      <div class="linha-valor subtotal"><span class="rot">Subtotal</span><span class="val" id="subtotal">R$ {{ number_format($total, 2, ',', '.') }}</span></div>
      <div class="linha-valor frete"><span class="rot">Frete</span><span class="val" id="frete">R$ {{ number_format($frete, 2, ',', '.') }}</span></div>
      <div class="linha-valor total"><span class="rot">Total</span><span class="val" id="total">R$ {{ number_format($totalGeral, 2, ',', '.') }}</span></div>

      <div class="acoes">
        <button class="btn-voltar" type="button" id="voltar" hidden>VOLTAR</button>
        <button class="btn-finalizar" type="button" id="avancar">CONTINUAR</button>
      </div>
    </aside>
  </div>
</div>

<form id="form-finalizar" action="{{ route('compra.finalizar') }}" method="POST" hidden>
    @csrf
    <input type="hidden" name="nome">
    <input type="hidden" name="email">
    <input type="hidden" name="telefone">
    <input type="hidden" name="cep">
    <input type="hidden" name="estado">
    <input type="hidden" name="cidade">
    <input type="hidden" name="rua">
    <input type="hidden" name="numero">
    <input type="hidden" name="complemento">
    <input type="hidden" name="bairro">
    <input type="hidden" name="pagamento">
</form>

<script>
  const $ = id => document.getElementById(id);

  let etapa = 1;
  const rotulos = { 1: "CONTINUAR", 2: "CONTINUAR", 3: "FINALIZAR COMPRA" };

  function irPara(n) {
    etapa = n;
    document.querySelectorAll(".painel").forEach((p, i) => p.classList.toggle("ativo", i + 1 === n));
    document.querySelectorAll(".etapa").forEach(e => {
      const i = +e.dataset.etapa;
      e.classList.toggle("ativa", i === n);
      e.classList.toggle("feita", i < n);
    });
    document.querySelectorAll(".linha").forEach((l, i) => l.classList.toggle("feita", i + 1 < n));
    $("voltar").hidden = n === 1;
    $("avancar").textContent = rotulos[n];
    $("erro").hidden = true;
    if (n === 3) preencherRevisao();
    window.scrollTo({ top: 0, behavior: "smooth" });
  }

  function erro(msg) { $("erro").textContent = msg; $("erro").hidden = false; }

  function validar() {
    if (etapa === 1) {
      const form = $("form-entrega");
      if (!form.checkValidity()) { form.reportValidity(); return false; }
    }
    if (etapa === 2) {
      const pg = document.querySelector('input[name="pagamento"]:checked');
      if (!pg) { erro("Escolha uma forma de pagamento para continuar."); return false; }
      if (pg.value === "Cartão de crédito") {
        const f = $("det-cartao");
        if (![...f.querySelectorAll("input")].every(i => i.value.trim())) {
          erro("Preencha todos os dados do cartão."); return false;
        }
      }
    }
    return true;
  }

  $("avancar").onclick = () => {
    if (!validar()) return;
    if (etapa < 3) irPara(etapa + 1);
    else finalizar();
  };

  function finalizar(){
    const form = $("form-finalizar");

    ["nome", "email", "telefone", "cep", "estado", "cidade", "rua", "numero", "complemento", "bairro"]
      .forEach(campo => {form.elements[campo].value = $(campo).value.trim(); });

    form.elements["pagamento"].value =
      document.querySelector('input[name="pagamento"]:checked').value;

    $("avancar").disabled = true;
    form.submit();
  }

  $("voltar").onclick = () => irPara(etapa - 1);
  document.querySelectorAll(".editar").forEach(b => b.onclick = () => irPara(+b.dataset.ir));

  const avisos = {
    "Pix": "O código Pix será gerado na próxima etapa, depois de finalizar a compra.",
    "Boleto Bancário": "O boleto será gerado ao finalizar a compra e vence em 3 dias úteis.",
    "Nanacash": "O valor será debitado do seu saldo Nanacash."
  };
  document.querySelectorAll('input[name="pagamento"]').forEach(r => r.onchange = () => {
    const cartao = r.value === "Cartão de crédito";
    $("det-cartao").hidden = !cartao;
    $("det-outros").hidden = cartao;
    $("det-outros").textContent = avisos[r.value] || "";
    $("erro").hidden = true;
  });
  document.querySelector('input[name="pagamento"]:checked')?.onchange();

  function preencherRevisao() {
    const v = id => $(id).value.trim();
    const comp = v("complemento") ? ", " + v("complemento") : "";
    const cidade = $("cidade").selectedOptions[0].text;
    $("rev-entrega").innerHTML =
      `${v("nome")}<br>${v("email")} · ${v("telefone")}<br>` +
      `${v("rua")}, ${v("numero")}${comp} - ${v("bairro")}<br>` +
      `${cidade}/${v("estado")} · CEP ${v("cep")}`;
    $("rev-pagamento").textContent = document.querySelector('input[name="pagamento"]:checked').value;
  }

  const IBGE = "https://servicodados.ibge.gov.br/api/v1/localidades/estados";
  const estadosCarregados = fetch(IBGE + "?orderBy=nome").then(r => r.json()).then(lista => {
    lista.forEach(e => $("estado").add(new Option(e.nome, e.sigla)));

    // volta com o estado/cidade preenchidos quando o servidor recusa o formulário
    if ($("estado").dataset.antigo) {
      $("estado").value = $("estado").dataset.antigo;
      carregarCidades($("cidade").dataset.antigo);
    }
  }).catch(() => {});

  function carregarCidades(cidadeSelecionada = "") {
    const uf = $("estado").value;
    $("cidade").length = 1;
    if (!uf) return Promise.resolve();
    return fetch(`${IBGE}/${uf}/municipios?orderBy=nome`).then(r => r.json()).then(lista => {
      lista.forEach(c => $("cidade").add(new Option(c.nome, c.nome)));
      if (cidadeSelecionada) $("cidade").value = cidadeSelecionada;
    }).catch(() => {});
  }

  $("estado").onchange = () => carregarCidades();

  // ===== Preenche o endereço pelo CEP (ViaCEP) =====
  let ultimoCepBuscado = "";

  function avisoCep(msg) {
    $("cep-aviso").textContent = msg;
    $("cep-aviso").hidden = !msg;
  }

  async function buscarCep(cep) {
    if (cep === ultimoCepBuscado) return;
    ultimoCepBuscado = cep;
    avisoCep("Buscando endereço...");

    try {
      const resposta = await fetch(`https://viacep.com.br/ws/${cep}/json/`);
      const endereco = await resposta.json();

      // o usuário mudou o CEP enquanto a busca acontecia
      if ($("cep").value.replace(/\D/g, "") !== cep) return;

      if (endereco.erro) {
        avisoCep("CEP não encontrado. Preencha o endereço manualmente.");
        return;
      }

      // CEPs de cidades pequenas às vezes não têm rua/bairro: não apaga o que o usuário digitou
      if (endereco.logradouro) $("rua").value = endereco.logradouro;
      if (endereco.bairro) $("bairro").value = endereco.bairro;

      await estadosCarregados;
      $("estado").value = endereco.uf;
      await carregarCidades(endereco.localidade);

      avisoCep("");
      $(endereco.logradouro ? "numero" : "rua").focus();
    } catch {
      avisoCep("Não foi possível buscar o CEP agora. Preencha o endereço manualmente.");
    }
  }

  $("cep").oninput = e => {
    const d = e.target.value.replace(/\D/g, "").slice(0, 8);
    e.target.value = d.length > 5 ? d.slice(0, 5) + "-" + d.slice(5) : d;

    if (d.length === 8) {
      buscarCep(d);
    } else {
      ultimoCepBuscado = "";
      avisoCep("");
    }
  };
</script>
@endsection
