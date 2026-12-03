console.log('Проверка формы подключена');

// =====================================
// ЗАДАЧА 1 и 2. ПРОВЕРКА ФОРМЫ
// =====================================

const form = document.querySelector('#registration-form');
const nameInput = document.querySelector('#student-name');
const emailInput = document.querySelector('#student-email');
const passwordInput = document.querySelector('#student-password');
const result = document.querySelector('#result');

form.addEventListener('submit', function (event) {
  event.preventDefault();

  const name = nameInput.value.trim();
  const email = emailInput.value.trim();
  const password = passwordInput.value;

  // Проверка имени
  if (name === '') {
    result.textContent = 'Введите имя';
    result.className = 'error';
    return;
  }

  if (name.length < 2) {
    result.textContent = 'Имя слишком короткое';
    result.className = 'error';
    return;
  }

  if (name.length > 30) {
    result.textContent = 'Имя слишком длинное';
    result.className = 'error';
    return;
  }

  // Проверка пустого email
  if (email === '') {
    result.textContent = 'Введите email';
    result.className = 'error';
    return;
  }

  // Учебная проверка email
  if (!email.includes('@') || !email.includes('.')) {
    result.textContent = 'Неверный email';
    result.className = 'error';
    return;
  }

  // Проверка пароля
  if (password.trim() === '') {
    result.textContent = 'Введите пароль';
    result.className = 'error';
    return;
  }

  if (password.length < 6) {
    result.textContent = 'Пароль слишком короткий';
    result.className = 'error';
    return;
  }

  // Успешная проверка
  result.textContent = `Данные проверены. Пользователь: ${name}, email: ${email}`;
  result.className = 'success';
});


// =====================================
// ЗАДАЧА 3. LOCALSTORAGE — ИМЯ
// =====================================

const saveBtn = document.querySelector('#save-name');
const showBtn = document.querySelector('#show-name');
const deleteBtn = document.querySelector('#delete-name');
const savedResult = document.querySelector('#saved-result');

saveBtn.addEventListener('click', function () {
  const name = nameInput.value.trim();

  if (name === '') {
    savedResult.textContent = 'Сначала введите имя';
    savedResult.className = 'error';
    return;
  }

  localStorage.setItem('studentName', name);
  savedResult.textContent = 'Имя сохранено';
  savedResult.className = 'success';
});

showBtn.addEventListener('click', function () {
  const name = localStorage.getItem('studentName');

  if (name === null) {
    savedResult.textContent = 'Имя не сохранено';
    savedResult.className = 'error';
  } else {
    savedResult.textContent = 'Ваше имя: ' + name;
    savedResult.className = 'success';
  }
});

deleteBtn.addEventListener('click', function () {
  localStorage.removeItem('studentName');
  savedResult.textContent = 'Имя удалено';
  savedResult.className = 'success';
});


// =====================================
// САМОСТОЯТЕЛЬНО. LOCALSTORAGE — ГРУППА
// =====================================

const groupInput = document.querySelector('#student-group');
const saveGroupBtn = document.querySelector('#save-group');
const showGroupBtn = document.querySelector('#show-group');
const groupResult = document.querySelector('#group-result');
const deletegroupBtn = document.querySelector('#delete-group');


saveGroupBtn.addEventListener('click', function () {
  const group = groupInput.value.trim();

  if (group === '') {
    groupResult.textContent = 'Введите название группы';
    groupResult.className = 'error';
    return;
  }

  localStorage.setItem('student-group', group);
  groupResult.textContent = 'Группа сохранена';
  groupResult.className = 'success';
});

showGroupBtn.addEventListener('click', function () {
  const group = localStorage.getItem('student-group');

  if (group === null) {
    groupResult.textContent = 'Группа не сохранена';
    groupResult.className = 'error';
  } else {
    groupResult.textContent = 'Ваша группа: ' + group;
    groupResult.className = 'success';
  }
});

deletegroupBtn.addEventListener('click', function () {
  localStorage.removeItem('student-group');
  groupInput.value = '';
groupResult.textContent = 'Группа удалена';
groupResult.className = 'message success'
});  


// =====================================
// ЗАДАЧА 4. ПЕРЕКЛЮЧЕНИЕ ТЕМЫ
// =====================================

const themeBtn = document.querySelector('#theme-btn');
const themeResult = document.querySelector('#theme-result');

const savedTheme = localStorage.getItem('theme');

if (savedTheme === 'dark') {
  document.body.classList.add('dark');
  themeResult.textContent = 'Тёмная тема включена';
} else {
  themeResult.textContent = 'Светлая тема включена';
}

themeBtn.addEventListener('click', function () {
  document.body.classList.toggle('dark');

  if (document.body.classList.contains('dark')) {
    localStorage.setItem('theme', 'dark');
    themeResult.textContent = 'Тёмная тема включена';
  } else {
    localStorage.setItem('theme', 'light');
    themeResult.textContent = 'Светлая тема включена';
  }
});


// =====================================
// ШАГ 6. МОИ НАСТРОЙКИ
// =====================================

const languageInput = document.querySelector('#favorite-language');
const saveLanguageBtn = document.querySelector('#save-language');
const loadLanguageBtn = document.querySelector('#load-language');
const clearLanguageBtn = document.querySelector('#clear-language');
const settingsResult = document.querySelector('#settings-result');

saveLanguageBtn.addEventListener('click', function () {
  const language = languageInput.value.trim();

  if (language === '') {
    settingsResult.textContent = 'Нельзя сохранить пустое значение';
    settingsResult.className = 'error';
    return;
  }

  localStorage.setItem('favoriteLanguage', language);
  settingsResult.textContent = 'Любимый язык программирования сохранён';
  settingsResult.className = 'success';
});

loadLanguageBtn.addEventListener('click', function () {
  const language = localStorage.getItem('favoriteLanguage');

  if (language === null) {
    settingsResult.textContent = 'Сохранённый язык не найден';
    settingsResult.className = 'error';
  } else {
    languageInput.value = language;
    settingsResult.textContent = 'Загружено: ' + language;
    settingsResult.className = 'success';
  }
});

clearLanguageBtn.addEventListener('click', function () {
  localStorage.removeItem('favoriteLanguage');
  languageInput.value = '';
  settingsResult.textContent = 'Сохранённое значение удалено';
  settingsResult.className = 'success';
});
