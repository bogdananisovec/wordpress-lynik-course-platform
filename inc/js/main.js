jQuery(document).ready(function ($) {
  var header = $(".header");

  $(window).on("scroll", function () {
      if ($(this).scrollTop() > 200) {
          header.addClass("fixed");
      } else {
          header.removeClass("fixed");
      }
  });
});



$(document).ready(function() {
  // Инициализация слайдера фото
  $('.slider__foto').slick({
    slidesToShow: 4,
    slidesToScroll: 1,
    autoplay: false,
    autoplaySpeed: 2000,
    arrows: false,
    dots: true,
    responsive: [
      {
        breakpoint: 575,
        settings: {
          slidesToShow: 1
        }
      }
    ]
  });

  // Обновление слайдера при переключении таба
  $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function(e) {
    $('.slider__foto').slick('setPosition');
  });

  // Инициализация слайдера видео
  $('.slider__video').slick({
    slidesToShow: 4,
    slidesToScroll: 1,
    autoplay: false,
    autoplaySpeed: 2000,
    arrows: false,
    dots: true,
    responsive: [
      {
        breakpoint: 575,
        settings: {
          slidesToShow: 1
        }
      }
    ]
  });
});



document.addEventListener("DOMContentLoaded", function() {
  var checkoutBlock = document.querySelector('.wp-block-woocommerce-checkout');
  if (checkoutBlock) {
      checkoutBlock.classList.add('container');
  }
});



$(document).ready(function () {
    $(".menu-open").click(function () {
      $(".menu").toggleClass("active");
    });
  });





jQuery(document).ready(function ($) {
  let selectedVariation = null;
  let selectedText = null;

  $(document).on('click', '.buy-now-button', function (e) {
    e.preventDefault();
    console.log('Кнопка Tarif ausgewählt нажата');

    const $button = $(this);
    const $parent = $button.closest('.tarif__item');
    const $select = $parent.find('.product-variations-select');
    const variationId = $select.val();
    const optionText = $select.find('option:selected').text();

    if (!variationId) {
      alert('Выберите вариант тарифа');
      return;
    }

    selectedVariation = variationId;
    selectedText = optionText;

    $('.custom-modal-overlay').fadeIn();
  });

  $(document).on('click', '#modal-continue', function () {
    console.log('Нажата кнопка "Продолжить"');

    const $modal = $(this).closest('.custom-modal-overlay');
    const email = $modal.find('#modal-email').val();

    if (!email || !email.includes('@')) {
      alert('Bitte geben Sie eine gültige E-Mail-Adresse ein.');
      return;
    }

    const matches = selectedText.match(/(\d+[.,]?\d*)/);
    if (!matches) {
      alert('Не удалось определить цену');
      return;
    }

    let price = matches[1].replace(',', '.');
    price = Math.round(parseFloat(price) * 100);

    fetch('/wp-json/custom/v1/create-checkout/', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        email: email,
        name: selectedText,
        amount: price,
        variation_id: selectedVariation  // должен быть ID вариации
      })
      
    })
      .then(res => res.json())
      .then(data => {
        console.log('Ответ от сервера:', data);
        if (data.url) {
          window.location.href = data.url;
        } else {
          alert('Ошибка: ' + (data.message || ''));
        }
      })
      .catch(err => {
        console.error('Ошибка при fetch:', err);
        alert('Ошибка соединения с сервером');
      });

    $modal.fadeOut();
  });

  $(document).on('click', '#modal-close', function () {
    $('.custom-modal-overlay').fadeOut();
  });
});
