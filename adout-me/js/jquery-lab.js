$(document).ready(function () {
  console.log('jQuery подключена');
  console.log('Версия:', $.fn.jquery);

  // Задача 1. Изменение текста
  $('#change-btn').click(function () {
    $('#message')
      .text('Я изучаю jQuery')
      .css({
        'color': 'green',
        'font-size': '20px'
      });
  });

  // Задача 2. Скрытие и показ
  $('#hide-btn').click(function () {
    $('#info-box').hide();
  });

  $('#show-btn').click(function () {
    $('#info-box').show();
  });

  $('#toggle-btn').click(function () {
    $('#info-box').toggle();
  });

  // Задача 3. Приветствие
  $('#hello-btn').click(function () {
    const name = $('#name-input').val().trim();

    if (name.length < 2) {
      $('#hello-result')
        .text('Введите имя')
        .removeClass('success')
        .addClass('error');
    } else {
      $('#hello-result')
        .text('Привет, ' + name + '!')
        .removeClass('error')
        .addClass('success');
    }
  });

  // Задача 4. AJAX
  $('#load-btn').click(function () {
    $('#users').text('Загрузка...');
    $('#user-count').text('');

    $.ajax({
      url: 'https://jsonplaceholder.typicode.com/users',
      method: 'GET',

      success: function (users) {
        $('#users').empty();

        for (const user of users) {
          const card = $('<div>').addClass('card');

          $('<h3>').text(user.name).appendTo(card);
          $('<p>').text('Email: ' + user.email).appendTo(card);
          $('<p>').text('Телефон: ' + user.phone).appendTo(card);
          $('<p>').text('Город: ' + user.address.city).appendTo(card);

          $('#users').append(card);
        }

        $('#user-count').text('Количество пользователей: ' + users.length);
      },

      error: function () {
        $('#users').text('Ошибка загрузки данных.');
        $('#user-count').text('');
      }
    });
  });

  // Итоговое задание
  $('#course-btn').click(function () {
    $('#course-info').toggle();

    $('#course-text').text(
      'Дисциплина: Веб-разработка | Группа: ИС-2к-25 | Студент: Балдашкин Павел и Мастеров Дмитрий'
    );
  });
});
