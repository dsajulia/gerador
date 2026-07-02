# Gerador de Pretextos

Trabalho Prático — Tópicos Emergentes (INFO 31 / INFO 32)
Tema: Gerador de Pretextos | Modo implementado: **geração pré-definida**

> Observação: por orientação do professor, esta entrega **não usa Bootstrap**
> (não deu tempo de trabalhar o conteúdo em aula). A interface foi feita com
> HTML, CSS próprio e JavaScript puro, mantendo os demais requisitos do
> enunciado (API própria, JSON, exibição dinâmica, reroll de elementos etc.).

## Integrantes

- [Nome 1]
- [Nome 2]
- [Nome 3]

## Tema escolhido

**Opção 1 — Gerador de Pretextos**, que combina três elementos sorteados:

- culpado inesperado
- imprevisto bizarro
- consequência que impede a ação

## Modo implementado

- ✅ **Geração pré-definida** (sorteio de elementos + montagem da frase pela API em PHP)
- ⬜ Geração por IA — não implementada nesta entrega (botão "Gerar por IA"
  fica desabilitado na tela, com aviso de que é opcional)

## Como funciona

1. O usuário digita o assunto no campo "Qual assunto?".
2. Ao clicar em **Gerar pré-definida**, o JavaScript (`script.js`) faz uma
   requisição `fetch` para `api/gerar.php`.
3. A API sorteia um valor de cada uma das três listas (culpado, imprevisto,
   consequência), monta a frase final usando o assunto informado e devolve
   tudo em JSON.
4. A página atualiza a frase e os três elementos sem recarregar.
5. O usuário pode clicar em "trocar" em qualquer elemento para fazer o
   *reroll* apenas daquele elemento, mantendo os outros dois e o mesmo
   assunto.

## Estrutura de arquivos

```
trabalho-gerador/
  index.html      -> estrutura da página
  style.css       -> estilos próprios (sem framework)
  script.js       -> chamadas à API e atualização dinâmica da página
  api/
    gerar.php     -> API que sorteia elementos e monta a frase, retorna JSON
  README.md
```

## Como executar

1. É necessário ter PHP instalado (o `index.html` usa `fetch` para uma API
   em PHP, então não funciona apenas abrindo o arquivo no navegador).
2. Dentro da pasta `trabalho-gerador/`, rode:

   ```bash
   php -S localhost:8000
   ```

3. Abra `http://localhost:8000` no navegador.

## Exemplo de resposta da API

```json
{
  "gerador": "pretextos",
  "modo": "predefinido",
  "assunto": "Não fiz o trabalho",
  "elementos": {
    "culpado_inesperado": "meu pendrive",
    "imprevisto_bizarro": "confundiu meu arquivo com uma atualização urgente",
    "consequencia": "preciso recuperar o documento do limbo da nuvem"
  },
  "frase": "Não fiz o trabalho, pois meu pendrive confundiu meu arquivo com uma atualização urgente e preciso recuperar o documento do limbo da nuvem.",
  "reroll_disponivel": ["culpado_inesperado", "imprevisto_bizarro", "consequencia"],
  "linhas_maximas": 5
}
```
