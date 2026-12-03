console.log('Обработчики событий подключены');

// Задача 1. Обработка нажатия кнопки
const helloBtn = document.querySelector('#hello-btn');
const helloResult = document.querySelector('#hello-result');

helloBtn.addEventListener('click', function () {
  helloResult.textContent = 'Привет, студент!';
  helloResult.style.color = 'green';
  helloBtn.textContent = 'Уже нажато';
});


// Задача 2. Интерактивный счётчик
let count = 0;

const counter = document.querySelector('#counter');
const plusBtn = document.querySelector('#plus-btn');
const minusBtn = document.querySelector('#minus-btn');
const plus5Btn = document.querySelector('#plus5-btn');
const resetBtn = document.querySelector('#reset-btn');

plusBtn.addEventListener('click', function () {
  count += 1;
  counter.textContent = count;
});

minusBtn.addEventListener('click', function () {
  count -= 1;
  counter.textContent = count;
});

plus5Btn.addEventListener('click', function () {
  count += 5;
  counter.textContent = count;
});

resetBtn.addEventListener('click', function () {
  count = 0;
  counter.textContent = count;
});


// Задача 3. Приветствие пользователя
const nameInput = document.querySelector('#name-input');
const nameResult = document.querySelector('#name-result');
const nameLength = document.querySelector('#name-length');

nameInput.addEventListener('input', function () {
  const userName = nameInput.value.trim();

  if (userName === '') {
    nameResult.textContent = 'Введите ваше имя';
    nameLength.textContent = 'Количество символов: 0';
  } else {
    nameResult.textContent = `Привет, ${userName}!`;
    nameLength.textContent = `Количество символов: ${userName.length}`;
  }
});


// Задача 4. Переключение цвета блока
const colorBox = document.querySelector('#color-box');
const colorBtn = document.querySelector('#color-btn');

let isBlue = false;

colorBtn.addEventListener('click', function () {
  if (isBlue === false) {
    colorBox.style.backgroundColor = 'lightblue';
    colorBox.style.color = 'darkblue';
    colorBox.textContent = 'Цвет включён';
    isBlue = true;
  } else {
    colorBox.style.backgroundColor = 'white';
    colorBox.style.color = 'black';
    colorBox.textContent = 'Цвет выключен';
    isBlue = false;
  }
});


// Задача 5. Проверка формы
const feedbackForm = document.querySelector('#feedback-form');
const feedbackName = document.querySelector('#feedback-name');
const feedbackAge = document.querySelector('#feedback-age');
const formResult = document.querySelector('#form-result');

feedbackForm.addEventListener('submit', function (event) {
  event.preventDefault();

  const userName = feedbackName.value.trim();
  const userAge = feedbackAge.value.trim();

  if (userName === '' || userAge === '' || Number(userAge) <= 0) {
    formResult.textContent = 'Ошибка: заполните имя и возраст.';
    formResult.style.color = 'red';
  } else {
    formResult.textContent = `Спасибо, ${userName} годиков ${userAge} ! Данные проверены.`;
    formResult.style.color = 'green';

  }
});
