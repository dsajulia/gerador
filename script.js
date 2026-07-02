// ============================================
// Gerador de Pretextos — script.js
// Faz requisições para api/gerar.php e atualiza a página sem recarregar.
// ============================================

const campoAssunto = document.getElementById('assunto');
const btnPredefinida = document.getElementById('btn-predefinida');
const areaResultado = document.getElementById('area-resultado');
const badgeModo = document.getElementById('badge-modo');
const textoFrase = document.getElementById('texto-frase');
const mensagemErro = document.getElementById('mensagem-erro');
const botoesReroll = document.querySelectorAll('.btn-reroll');

// Guarda os últimos elementos sorteados, para permitir reroll individual
let estadoAtual = {
  assunto: '',
  elementos: {
    culpado_inesperado: '',
    imprevisto_bizarro: '',
    consequencia: ''
  }
};

function mostrarErro(msg) {
  mensagemErro.textContent = msg;
  mensagemErro.hidden = false;
}

function esconderErro() {
  mensagemErro.hidden = true;
}

function definirCarregando(carregando) {
  btnPredefinida.disabled = carregando;
  botoesReroll.forEach((btn) => (btn.disabled = carregando));
  btnPredefinida.textContent = carregando ? 'Gerando...' : 'Gerar pré-definida';
}

function atualizarTela(dados) {
  badgeModo.textContent = dados.modo === 'predefinido' ? 'predefinido' : dados.modo;
  badgeModo.classList.toggle('fallback', dados.modo !== 'predefinido');

  textoFrase.textContent = dados.frase;

  estadoAtual.assunto = dados.assunto;
  estadoAtual.elementos = dados.elementos;

  Object.keys(dados.elementos).forEach((chave) => {
    const alvo = document.querySelector(`[data-valor="${chave}"]`);
    if (alvo) alvo.textContent = dados.elementos[chave];
  });

  areaResultado.hidden = false;
}

async function chamarApi(params) {
  esconderErro();
  definirCarregando(true);

  try {
    const query = new URLSearchParams(params).toString();
    const resposta = await fetch(`api/gerar.php?${query}`);

    if (!resposta.ok) {
      throw new Error('A API retornou um erro.');
    }

    const dados = await resposta.json();

    if (dados.erro && !dados.frase) {
      mostrarErro(dados.erro);
      return;
    }

    atualizarTela(dados);
  } catch (erro) {
    mostrarErro('Não foi possível gerar a frase agora. Tente novamente.');
    console.error(erro);
  } finally {
    definirCarregando(false);
  }
}

// Gerar frase nova (sorteia os três elementos)
btnPredefinida.addEventListener('click', () => {
  const assunto = campoAssunto.value.trim();

  if (!assunto) {
    mostrarErro('Preencha o campo "Qual assunto?" antes de gerar.');
    return;
  }

  chamarApi({
    tipo: 'pretextos',
    modo: 'predefinido',
    assunto
  });
});

// Reroll de um elemento específico, mantendo os outros dois
botoesReroll.forEach((botao) => {
  botao.addEventListener('click', () => {
    if (!estadoAtual.assunto) {
      mostrarErro('Gere uma frase primeiro antes de trocar um elemento.');
      return;
    }

    const chave = botao.dataset.elemento;

    chamarApi({
      tipo: 'pretextos',
      modo: 'predefinido',
      assunto: estadoAtual.assunto,
      reroll: chave,
      atual_culpado_inesperado: estadoAtual.elementos.culpado_inesperado,
      atual_imprevisto_bizarro: estadoAtual.elementos.imprevisto_bizarro,
      atual_consequencia: estadoAtual.elementos.consequencia
    });
  });
});

// Permite gerar apertando Enter no campo de assunto
campoAssunto.addEventListener('keydown', (evento) => {
  if (evento.key === 'Enter') {
    btnPredefinida.click();
  }
});
