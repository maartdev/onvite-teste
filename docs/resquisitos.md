<!-- Por que o sistema existe e o que ele precisa fazer -->

# Requisitos do sistema — E-commerce Onvit-e

## Contexto
E-commerce direcionado a pequenos empreendedores que concentram suas vendas em produtos
personalizados, que necessitam de visibilidade de mercado e aumento de vendas, visando
alcançar um público maior. **Caso de uso de referência**: loja de camisetas personalizadas universitárias.

## Problema <!-- Divisão por atores -->
### Do vendedor
Falta de visibilidade de mercado; Baixo volume de vendas em balcão; Ausência de alcance de público alvo; Trabalho manual sucetível a erros.

### Do consumidor
Falta de personalização nas peças oferecidas; Falta de inclusão do consumidor na criação do produto.

## Usuários do sistema
**Empreendedor:** Responsável pela fabricação de produtos, venda, entrega e sua administração.

**Consumidor:** Responsável pela compra dos produtos disponibilizados pelo empreendedor, incluindo a co-criação de produtos através da aba de sugestões.    

## Solução proposta
- **Visualização de catálogo** -- Galeria de produtos filtrável por curso, atlética e tipo de peça, permitindo que o consumidor encontre rapidamente itens ligados à sua própria identidade acadêmica, e não um catálogo genérico misturado.

- **Paínel de gestão** -- Painel do empreendedor com visão consolidada de pedidos ativos, projetos em andamento na aba de sugestões (com status: em votação, meta batida, meta expirada), estoque de peças prontas e histórico de vendas por período.

- **Aba de destaque** -- Exibe os produtos mais vendidos e os projetos da aba de sugestões que mais rapidamente se aproximam da meta, dando visibilidade extra a quem está prestes a viabilizar a própria ideia.

- **Aba de novidades** -- Além de lançamentos recentes, mostra projetos recém-aprovados pelo vendedor que ainda estão em fase de captação de depósitos, funcionando como vitrine de antecipação (o cliente já pode participar de algo antes de existir).

- **Avaliação de produto** -- Espaço para o consumidor relatar sua experiência, através de comentários e uma nota individual.

- **Sistema de crédito** -- Permite que o cliente acumule e utilize créditos em compras futuras dentro da plataforma.

- **Registração de compras** -- Registro interno de tendências de compra por usuário e tipo de personalização, usado pelo empreendedor para decidir quais estampas têm mais potencial antes de aprovar novos projetos na aba de sugestões.

- **Aba de sugestões** -- Cliente sugere/personaliza um produto, ganha créditos ao publicá-lo, e outros usuários curtem ou depositam sinal até bater uma meta mínima de produção; se bater, produto é fabricado e quem depositou ganha desconto; se não bater, valor vira crédito.

## Fora do escopo
- Aplicativo mobile nativo (sistema é apenas web); 
- controle de produção/fabricaçãofísica (o sistema gerencia pedidos e pagamentos, não o processo de manufatura em si);
- processamento próprio de pagamento (utiliza gateway de pagamento terceirizado).

