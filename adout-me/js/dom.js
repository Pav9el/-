console.log('DOM подключен');

// Задача 1. Изменение текста
const mainTitle = document.querySelector('#main-title'); // присваивает значение <h1 id="main-title">Изучаем JavaScript DOM</h1>
mainTitle.textContent = 'Моя первая работа с DOM'; // меняет заголовок на Моя первая работа с DOM

mainTitle.textContent = 'Практическая работа - Балдашкин Павел и Мастеров Дмитрий'; 
const message = document.querySelector('#message'); // через #message присваивает значение const message
message.textContent = 'Теперь я умею менять содержимое страницы!'; // меняет текст на Теперь я умею менять содержимое страницы!

// Задача 2. Электронная визитка
const studentName = 'Балдашкин Павел и Мастеров Дмитрий';
const studentGroup = 'ИС-2к-25';

document.querySelector('#student-name').textContent = `Студент: ${studentName}`; // через #student-name присваивает значение const studentName

document.querySelector('#student-group').textContent = `Группа: ${studentGroup}`; // через #student-group присваивает значение const studentGroup

// Задача 3. Изменение стилей
const productCard = document.querySelector('#product-card');

productCard.style.backgroundColor = '#e8f5e9';
productCard.style.padding = '24px';
const productName = document.querySelector('#product-name');
productName.style.color = 'blue';
productCard.style.borderRadius = '300px';

const productPrice = document.querySelector('#product-price');

productPrice.style.color = 'green';
productPrice.style.fontWeight = 'bold';

// Задача 4. Работа со списком
const items = document.querySelectorAll('#subjects li');


console.log('Новое количество предметов:', items.length);
items[0].textContent = 'Веб-разработка';
items[items.length - 1].style.fontWeight = 'bold';

for (const item of items) {
  item.style.color = 'darkblue';
  item.style.fontSize = '20px';
}

// Задача 5. Управление классами
const statusText = document.querySelector('#status');

statusText.classList.add('success'); // означает выполнено, warning не выполнено
statusText.textContent = 'Статус: выполнено';