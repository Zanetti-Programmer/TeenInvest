(function () {
  'use strict'
  document.querySelectorAll('[data-bs-toggle="offcanvas"]').forEach(function (el) {
    el.addEventListener('click', function () {
      var target = document.querySelector('.offcanvas-collapse')
      if (target) target.classList.toggle('open')
    })
  })
})()
