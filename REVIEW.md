# Revisão de código

## Bloqueia
- Quebra o app (não sobe, rota quebrada, teste falhando).
- Perde ou corrompe dado (migration destrutiva sem caminho de volta, escrita sem validação).
- Quebra o contrato da API (`{data}` no sucesso, `{message}` no erro, bloco `pagination`, nomes de campos).
- Vaza segredo (`.env`, chave, token) ou devolve `$e->getMessage()` ao cliente.
- Qualquer código, dado ou referência da clínica/empregador.

## Observação
- Estilo, nomes, organização de pastas, pequenas duplicações.
- Sugestões de melhoria que não mudam comportamento.

Estilo nunca trava o projeto.
