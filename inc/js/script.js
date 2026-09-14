$(document).ready(function(){
    $('.slider').slick({
      dots: true,
      infinite: true,
      arrows: true,
      speed: 300,
      spaceBetween: 35,
      slidesToShow: 3,
      responsive: [
              {
                  breakpoint: 991, 
                  settings: {
                    arrows: false,
                      slidesToShow: 2 
                  }
              },
              {
                  breakpoint: 767, 
                  settings: {
                      arrows: false,
                      slidesToShow: 1 
                  }
              }
          ],
    });
    
  });
  
  

  
  
  $(window).on('load', function() {
    $('.employees__slider').slick({
        dots: true,            // Показывать точки навигации
        infinite: true,        // Бесконечная прокрутка
        speed: 300,            // Скорость анимации переключения слайда
        slidesToShow: 1,       // Количество слайдов, которые показываются одновременно
        variableWidth: false,  // Отключаем переменную ширину для слайдов
        arrows: true,          // Показывать стрелки навигации
        autoplay: false,       // Отключить автопрокрутку
        autoplaySpeed: 2000,   // Скорость автопрокрутки (если бы она была включена)
        responsive: [
            {
                breakpoint: 1170, // Изменение настроек на экране меньше 1170 пикселей
                settings: {
                    slidesToShow: 1  // Показать 3 слайда одновременно
                }
            },
            {
                breakpoint: 992,  // Изменение настроек на экране меньше 992 пикселей
                settings: {
                    slidesToShow: 1  // Показать 2 слайда одновременно
                }
            },
            {
                breakpoint: 576,  // Изменение настроек на экране меньше 576 пикселей
                settings: {
                    slidesToShow: 1  // Показать 1 слайд одновременно
                }
            }
        ]
    });
  });

  
  
  

  
    $(window).on('load', function() {
      $('.recall__slider').slick({
          dots: false,            // Показывать точки навигации
          infinite: true,        // Бесконечная прокрутка
          speed: 300,            // Скорость анимации переключения слайда
          slidesToShow: 1,       // Количество слайдов, которые показываются одновременно
          variableWidth: false,  // Отключаем переменную ширину для слайдов
          arrows: true,          // Показывать стрелки навигации
          autoplay: false,       // Отключить автопрокрутку
          autoplaySpeed: 2000,   // Скорость автопрокрутки (если бы она была включена)
          responsive: [
              {
                  breakpoint: 1170, // Изменение настроек на экране меньше 1170 пикселей
                  settings: {
                      slidesToShow: 1  // Показать 3 слайда одновременно
                  }
              },
              {
                  breakpoint: 992,  // Изменение настроек на экране меньше 992 пикселей
                  settings: {
                      slidesToShow: 1  // Показать 2 слайда одновременно
                  }
              },
              {
                  breakpoint: 576,  // Изменение настроек на экране меньше 576 пикселей
                  settings: {
                      slidesToShow: 1  // Показать 1 слайд одновременно
                  }
              }
          ]
      });
    });
    $(window).on('load', function() {
      $('.business-services__slider').slick({
          dots: false,            // Показывать точки навигации
          infinite: true,        // Бесконечная прокрутка
          speed: 300,            // Скорость анимации переключения слайда
          slidesToShow: 3,       // Количество слайдов, которые показываются одновременно
          variableWidth: false,  // Отключаем переменную ширину для слайдов
          arrows: true,          // Показывать стрелки навигации
          autoplay: false,       // Отключить автопрокрутку
          autoplaySpeed: 2000,   // Скорость автопрокрутки (если бы она была включена)
          responsive: [
              {
                  breakpoint: 1170, // Изменение настроек на экране меньше 1170 пикселей
                  settings: {
                      slidesToShow: 2  // Показать 3 слайда одновременно
                  }
              },
              {
                  breakpoint: 992,  // Изменение настроек на экране меньше 992 пикселей
                  settings: {
                      slidesToShow: 1,  // Показать 2 слайда одновременно
                      variableWidth: true
                  }
              },
              {
                  breakpoint: 576,  // Изменение настроек на экране меньше 576 пикселей
                  settings: {
                      slidesToShow: 1,  // Показать 1 слайд одновременно
                      variableWidth: true
                  }
              }
          ]
      });
    });

