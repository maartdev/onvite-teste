# Documentação do banco de dados

## Módulo Cadastral

**CLIENTE**: (id_cliente, nome, email, senha, saldo_creditos) <!-- JWT -->

**LOGRADOURO**: (id_log(PK), rua, cep, uf, num, )

**PRODUTO**: (id_produto(PK), descr, valor_custo, valor_prod, qntd, qntd_ven, nome_prod)

**POSSUI**: (id_prod(PK), id_imagem(PK), url_img)

**IMG_PROD**: (id_img(PK), url)

**COMPRA**: (id_compra(PK), id_produto(FK), id_cli(FK),  valor_total)

**PAGAMENTO**: (a definir..)


## Módulo de Sugestões
**PEDIDO** (id_pedido, id_cliente (FK), gola, cor, estampa_img, estampa_pos, texto, tecido, qntd, observacao)

**SUGESTAO** (id_sug, id_pedido (FK), status, data_publicacao, meta_depositos, preco_total, prazo, creditos, data_publicacao)

**DEPOSITO** (id_deposito, id_cliente (FK), id_sug (FK), valor, data)

**CURTIDA** (id_curtida, id_cliente (FK), id_sug (FK))
