// Comportamentos comuns das páginas (sem jQuery).
(function () {
  'use strict'

  // Botão "voltar ao topo"
  var voltar = document.querySelector('.back-to-top')
  if (voltar) {
    var alternar = function () {
      voltar.classList.toggle('active', window.scrollY > 100)
    }
    window.addEventListener('scroll', alternar, { passive: true })
    alternar()
    voltar.addEventListener('click', function (ev) {
      ev.preventDefault()
      window.scrollTo({ top: 0, behavior: 'smooth' })
    })
  }

  // Confirmação antes de ações sem volta (excluir): <form data-confirmar="Pergunta?">
  document.querySelectorAll('form[data-confirmar]').forEach(function (f) {
    f.addEventListener('submit', function (ev) {
      if (!window.confirm(f.dataset.confirmar)) ev.preventDefault()
    })
  })

  // Remove o preloader, se a página tiver um
  window.addEventListener('load', function () {
    var pre = document.getElementById('preloader')
    if (pre) pre.remove()
  })
})()
