/**
 * Envia os formulários do Contact Form 7 para o middleware de formulários
 * (repositório upProjetos/middleware-forms-UP) em vez do próprio WordPress.
 *
 * Por quê: com o WAF do site em modo somente leitura, só GET/HEAD chegam ao
 * WordPress, e o envio do CF7 é um POST. O middleware faz o papel do CF7
 * (validação, antispam, e-mail, webhooks do Make) e responde no mesmo formato.
 *
 * Como: o CF7 5.7 monta o objeto global com `wpcf7 = {init, submit, ...}` e o
 * evento de envio do formulário chama `wpcf7.submit(form)`. Este script troca
 * essa função depois que o CF7 inicia. Só os formulários mapeados no PHP
 * (upsitesForms.forms) passam por aqui; os demais seguem com o CF7 normal.
 *
 * O resto do CF7 continua igual: validação no navegador, reset (GET), estilos.
 * Daqui sai o mesmo estado visual (classes, mensagens, erros por campo) e os
 * mesmos eventos (wpcf7mailsent, wpcf7invalid...), que o GTM pode estar ouvindo.
 */
(function () {
  'use strict';

  var cfg = window.upsitesForms;
  if (!cfg || !cfg.endpoint || !cfg.forms) return;

  var ERRO_REDE = 'Ocorreu um erro ao tentar enviar sua mensagem. Tente novamente mais tarde.';
  var ERRO_RECAPTCHA = 'Marque a caixa "Não sou um robô" para enviar.';

  // ------------------------------------------------- reCAPTCHA v2 (caixa)

  var API_RECAPTCHA = 'https://www.google.com/recaptcha/api.js?render=explicit&hl=pt-BR';
  var GATILHOS = ['focusin', 'pointerdown', 'touchstart', 'keydown'];

  /**
   * O api.js do Google só entra quando alguém mexe num formulário: no
   * carregamento da página ele custava ~1 MB e segundos no GTmetrix/PageSpeed.
   * Uma vez por página; o plugin upsites-cf7-multistep faz o mesmo e cada um
   * confere se o outro já pôs o script.
   */
  function carregarRecaptcha() {
    if (window.grecaptcha || document.querySelector('script[src*="recaptcha/api.js"]')) return;
    var s = document.createElement('script');
    s.src = API_RECAPTCHA;
    s.async = true;
    document.head.appendChild(s);
  }

  /** Chama acao() na primeira interação com o elemento. */
  function naPrimeiraInteracao(el, acao) {
    function disparar() {
      GATILHOS.forEach(function (t) { el.removeEventListener(t, disparar, true); });
      acao();
    }
    GATILHOS.forEach(function (t) { el.addEventListener(t, disparar, { capture: true, passive: true }); });
  }

  /** Espera o api.js do Google (carregado com render=explicit) ficar pronto. */
  function quandoRecaptcha(cb) {
    var tentativas = 0;
    (function tentar() {
      if (window.grecaptcha && typeof window.grecaptcha.render === 'function') return cb(window.grecaptcha);
      if (++tentativas < 150) window.setTimeout(tentar, 200); // até ~30 s
    })();
  }

  /**
   * Põe a caixa "Não sou um robô" logo acima do botão de envio. O widget cria
   * o campo g-recaptcha-response dentro do form, que vai junto no envio.
   * O wrap com data-name="recaptcha" é onde marcarErro() põe a mensagem.
   */
  function montarRecaptcha(form) {
    if (!cfg.recaptchaSiteKey || form.querySelector('[data-upsites-recaptcha]')) return;

    // <button> sem type também é de envio (alguns formulários do tema usam).
    var botao = form.querySelector('[type="submit"], button:not([type])');
    if (!botao || !botao.parentNode) return;

    var wrap = document.createElement('span');
    wrap.className = 'wpcf7-form-control-wrap';
    wrap.setAttribute('data-name', 'recaptcha');
    wrap.setAttribute('data-upsites-recaptcha', '1');
    wrap.style.display = 'block';
    wrap.style.margin = '12px 0';
    // Formulários em grade (ex.: cookies) ou flex: a caixa ocupa a linha
    // inteira, acima do botão, em vez de cair numa coluna estreita.
    wrap.style.gridColumn = '1 / -1';
    wrap.style.flexBasis = '100%';

    var caixa = document.createElement('div');
    caixa.className = 'wpcf7-form-control';
    wrap.appendChild(caixa);

    // Botão preso numa área nomeada da grade (grid-template-areas, ex.: o
    // formulário de cookies): uma linha nova cairia ABAIXO dele. Caixa e botão
    // vão juntos num bloco que ocupa a área do botão.
    var pai = botao.parentNode;
    var csBotao = window.getComputedStyle(botao);
    var larguraBotao = botao.getBoundingClientRect().width;
    if (window.getComputedStyle(pai).display.indexOf('grid') !== -1 && csBotao.gridRowStart !== 'auto') {
      var grupo = document.createElement('div');
      grupo.style.gridArea = csBotao.gridArea;
      pai.insertBefore(grupo, botao);
      grupo.appendChild(wrap);
      grupo.appendChild(botao);
      wrap.style.gridColumn = '';
      // Fora da grade o botão perde o esticamento: mantém a largura de antes.
      if (larguraBotao && botao.getBoundingClientRect().width < larguraBotao - 1) botao.style.width = '100%';
    } else {
      pai.insertBefore(wrap, botao);
    }

    // A caixa só aparece depois da primeira interação: o espaço dela fica
    // reservado para a página não pular quando ela chegar.
    var compacta = wrap.clientWidth && wrap.clientWidth < 304;
    caixa.style.minHeight = compacta ? '144px' : '78px';

    naPrimeiraInteracao(form, function () {
      carregarRecaptcha();
      quandoRecaptcha(function (g) {
        try {
          form.upsitesRecaptcha = g.render(caixa, {
            sitekey: cfg.recaptchaSiteKey,
            // A caixa normal tem 304 px; em coluna estreita usa a compacta.
            size: compacta ? 'compact' : 'normal',
          });
        } catch (e) { /* reCAPTCHA indisponível: o middleware decide */ }
      });
    });
  }

  function tokenRecaptcha(form) {
    if (form.upsitesRecaptcha === undefined || !window.grecaptcha) return null; // caixa não montou
    try {
      return window.grecaptcha.getResponse(form.upsitesRecaptcha) || '';
    } catch (e) {
      return null;
    }
  }

  /** O token só vale um envio: depois de qualquer resposta, a caixa volta a zero. */
  function reiniciarRecaptcha(form) {
    if (form.upsitesRecaptcha === undefined || !window.grecaptcha) return;
    try {
      window.grecaptcha.reset(form.upsitesRecaptcha);
    } catch (e) { /* ignora */ }
  }

  // Mesma tradução de status → classe do CF7 (includes/js/index.js).
  var CLASSES = {
    init: 'init',
    validation_failed: 'invalid',
    acceptance_missing: 'unaccepted',
    spam: 'spam',
    aborted: 'aborted',
    mail_sent: 'sent',
    mail_failed: 'failed',
    submitting: 'submitting',
    resetting: 'resetting',
    validating: 'validating',
  };

  // Respostas do middleware que não existem no CF7 viram falha de envio.
  var STATUS_CF7 = ['mail_sent', 'mail_failed', 'validation_failed', 'spam', 'acceptance_missing', 'aborted'];

  function definirStatus(form, status) {
    var classe = CLASSES[status] || 'failed';
    var anterior = form.getAttribute('data-status');
    form.wpcf7.status = classe;
    form.setAttribute('data-status', classe);
    form.classList.add(classe);
    if (anterior && anterior !== classe) form.classList.remove(anterior);
    return classe;
  }

  function disparar(form, tipo, detalhe) {
    form.dispatchEvent(new CustomEvent('wpcf7' + tipo, { bubbles: true, detail: detalhe }));
  }

  function leitorDeTela(form) {
    return form.wpcf7.parent ? form.wpcf7.parent.querySelector('.screen-reader-response') : null;
  }

  function limparErros(form) {
    form.querySelectorAll('.wpcf7-not-valid-tip').forEach(function (el) { el.remove(); });
    form.querySelectorAll('.wpcf7-form-control-wrap [aria-invalid]').forEach(function (el) {
      el.setAttribute('aria-invalid', 'false');
    });
    form.querySelectorAll('.wpcf7-form-control').forEach(function (el) {
      el.classList.remove('wpcf7-not-valid');
      el.removeAttribute('aria-describedby');
      if (typeof el.setCustomValidity === 'function') el.setCustomValidity('');
    });

    var sr = leitorDeTela(form);
    if (sr) {
      var lista = sr.querySelector('ul');
      if (lista) lista.innerHTML = '';
      var status = sr.querySelector('[role="status"]');
      if (status) status.innerText = '';
    }
    form.querySelectorAll('.wpcf7-response-output').forEach(function (el) { el.innerText = ''; });
  }

  function marcarErro(form, campo, mensagem) {
    var idErro = (form.wpcf7.unitTag + '-ve-' + campo).replace(/[^0-9a-z_-]+/gi, '');
    var controle = form.querySelector('.wpcf7-form-control-wrap[data-name="' + campo + '"] .wpcf7-form-control');

    var sr = leitorDeTela(form);
    var lista = sr ? sr.querySelector('ul') : null;
    if (lista) {
      var item = document.createElement('li');
      item.id = idErro;
      if (controle && controle.id) {
        var link = document.createElement('a');
        link.href = '#' + controle.id;
        link.textContent = mensagem;
        item.appendChild(link);
      } else {
        item.textContent = mensagem;
      }
      lista.appendChild(item);
    }

    form.querySelectorAll('.wpcf7-form-control-wrap[data-name="' + campo + '"]').forEach(function (wrap) {
      var dica = document.createElement('span');
      dica.className = 'wpcf7-not-valid-tip';
      dica.setAttribute('aria-hidden', 'true');
      dica.textContent = mensagem;
      wrap.appendChild(dica);

      wrap.querySelectorAll('[aria-invalid]').forEach(function (el) { el.setAttribute('aria-invalid', 'true'); });
      wrap.querySelectorAll('.wpcf7-form-control').forEach(function (el) {
        el.classList.add('wpcf7-not-valid');
        el.setAttribute('aria-describedby', idErro);
        if (typeof el.setCustomValidity === 'function') el.setCustomValidity(mensagem);
      });
    });
  }

  function lerCampos(form, submitter) {
    var dados = new FormData(form);
    if (submitter && submitter.name) dados.append(submitter.name, submitter.value);

    var corpo = {};
    var inputs = [];
    dados.forEach(function (valor, nome) {
      if (/^_/.test(nome)) return; // campos internos do CF7 (_wpcf7, _wpcf7_unit_tag...)
      if (typeof valor !== 'string') return; // arquivos: nenhum formulário mapeado usa
      inputs.push({ name: nome, value: valor });
      var chave = nome.replace(/\[\]$/, '');
      if (Object.prototype.hasOwnProperty.call(corpo, chave)) {
        corpo[chave] = [].concat(corpo[chave], valor);
      } else {
        corpo[chave] = valor;
      }
    });
    corpo._url = window.location.href;

    return { corpo: corpo, inputs: inputs, formData: dados };
  }

  function enviarAoMiddleware(idMiddleware, corpo) {
    return window
      .fetch(cfg.endpoint.replace(/\/$/, '') + '/formularios/' + encodeURIComponent(idMiddleware), {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify(corpo),
        credentials: 'omit',
      })
      .then(function (r) {
        return r.json().catch(function () {
          return { status: 'mail_failed', message: ERRO_REDE };
        });
      })
      .catch(function () {
        return { status: 'mail_failed', message: ERRO_REDE };
      })
      .then(function (resposta) {
        if (!resposta || STATUS_CF7.indexOf(resposta.status) === -1) {
          return { status: 'mail_failed', message: (resposta && resposta.message) || ERRO_REDE };
        }
        return resposta;
      });
  }

  function enviar(form, opcoes, mapa) {
    var lidos = lerCampos(form, opcoes && opcoes.submitter);
    var detalhe = {
      contactFormId: form.wpcf7.id,
      pluginVersion: form.wpcf7.pluginVersion,
      contactFormLocale: form.wpcf7.locale,
      unitTag: form.wpcf7.unitTag,
      containerPostId: form.wpcf7.containerPost,
      status: form.wpcf7.status,
      inputs: lidos.inputs,
      formData: lidos.formData,
    };

    limparErros(form);

    // Caixa montada e não marcada: nem envia. (Se ela não montou, por exemplo
    // com o Google bloqueado, o envio segue e o middleware decide.)
    var envio;
    if (tokenRecaptcha(form) === '') {
      envio = Promise.resolve({
        status: 'validation_failed',
        message: ERRO_RECAPTCHA,
        invalid_fields: [{ field: 'recaptcha', message: ERRO_RECAPTCHA }],
      });
    } else {
      disparar(form, 'beforesubmit', detalhe);
      definirStatus(form, 'submitting');
      envio = enviarAoMiddleware(mapa.id, lidos.corpo);
    }

    return envio.then(function (resposta) {
      reiniciarRecaptcha(form);

      var classe = definirStatus(form, resposta.status);
      detalhe.status = resposta.status;
      detalhe.apiResponse = resposta;

      if (['invalid', 'unaccepted', 'spam', 'aborted'].indexOf(classe) !== -1) {
        disparar(form, classe, detalhe);
      } else if (classe === 'sent' || classe === 'failed') {
        disparar(form, 'mail' + classe, detalhe);
      }
      disparar(form, 'submit', detalhe);

      if (resposta.status === 'mail_sent') {
        // O reset do CF7 (GET .../refill) volta o status para "sent".
        form.wpcf7.resetOnMailSent = true;
        form.reset();
      }

      (resposta.invalid_fields || []).forEach(function (f) {
        marcarErro(form, f.field, f.message);
      });

      var sr = leitorDeTela(form);
      var status = sr ? sr.querySelector('[role="status"]') : null;
      if (status) status.insertAdjacentText('beforeend', resposta.message || '');
      form.querySelectorAll('.wpcf7-response-output').forEach(function (el) {
        el.innerText = resposta.message || '';
      });

      // O plugin wpcf7-redirect redirecionava a partir da resposta do
      // WordPress; agora a página de destino vem do mapa do tema.
      if (resposta.status === 'mail_sent' && mapa.redirect) {
        window.location.href = mapa.redirect;
      }

      return resposta;
    });
  }

  function instalar() {
    if (typeof window.wpcf7 === 'undefined' || typeof window.wpcf7.submit !== 'function') return;
    if (window.wpcf7.submit.upsitesMiddleware) return; // já instalado

    var original = window.wpcf7.submit;

    window.wpcf7.submit = function (form, opcoes) {
      var mapa = form && form.wpcf7 ? cfg.forms[String(form.wpcf7.id)] : null;
      if (!mapa || window.wpcf7.blocked) {
        return original.apply(this, arguments);
      }
      return enviar(form, opcoes || {}, mapa);
    };
    window.wpcf7.submit.upsitesMiddleware = true;

    document.querySelectorAll('form.wpcf7-form').forEach(function (form) {
      if (form.wpcf7 && cfg.forms[String(form.wpcf7.id)]) montarRecaptcha(form);
    });
  }

  // O CF7 monta window.wpcf7.submit num listener de DOMContentLoaded. Este
  // script vem depois dele (dependência no PHP), então este listener roda depois
  // do dele. Não dá para testar só readyState === 'loading': em produção o
  // LiteSpeed junta os scripts num arquivo com defer, que roda com a página em
  // 'interactive' mas ANTES do DOMContentLoaded — instalar na hora pegaria o
  // wpcf7 ainda sem submit. O load fica de reserva.
  if (document.readyState === 'complete') {
    instalar();
  } else {
    document.addEventListener('DOMContentLoaded', instalar);
    window.addEventListener('load', instalar);
  }
})();
