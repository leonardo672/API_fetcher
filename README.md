# Проект API Fetcher

## 📌 Краткое резюме проекта

- **Цель:** Загружать данные с нескольких API и сохранять их в базу данных MySQL с использованием Laravel.  
- **Команда для запуска:** `php artisan api:fetch-all`  
- **Результат:** Данные из API `/api/sales`, `/api/orders`, `/api/stocks`, `/api/incomes` сохраняются в соответствующие таблицы с отметкой времени.  
- **Особенности:** Поддержка пагинации, обработка ошибок HTTP и некорректного JSON, логирование процессов для отладки.  
- **Онлайн-просмотр базы данных:** [https://homam.ct.ws/](https://homam.ct.ws/) — здесь находится наша база с таблицами, куда сохраняются данные из API с отметкой времени, что позволяет наглядно проверять результат работы проекта.

---

## 1️⃣ Описание проекта

Проект загружает данные с нескольких API и сохраняет их в базу данных MySQL с использованием Laravel.  
Эндпоинты для сбора данных:

- `/api/sales` — продажи / sales  
- `/api/orders` — заказы / orders  
- `/api/stocks` — остатки / stocks  
- `/api/incomes` — доходы / incomes  

⚠️ **Примечание по `/api/stocks`**:  
Этот эндпоинт не удалось загрузить. API вернуло ошибку: `dateFrom` должен быть позже вчерашнего дня.  
Это ограничение на стороне удаленного сервера, а не ошибка кода.

---

## 2️⃣ Как работает загрузка данных

Процесс загрузки данных реализован следующим образом:

1. **Получение данных с API**: `/api/sales`, `/api/orders`, `/api/stocks`, `/api/incomes`.  
2. **Пагинация:** команда обрабатывает несколько страниц API и продолжает загрузку, пока есть данные.  
3. **Сохранение в базу данных:** все элементы сохраняются в соответствующих таблицах с отметкой времени.  
4. **Обработка ошибок HTTP:** любые ответы с кодом отличным от 200 логируются, а исходный ответ сохраняется в базе данных для отладки; загрузка данного эндпоинта прекращается.  
5. **Обработка некорректного JSON:** если `json_decode` не удаётся или результат не является массивом, фиксируется ошибка и загрузка прекращается.  
6. **Логирование процессов:** информация о загрузке страниц, количестве сохранённых элементов и возникающих ошибках выводится в консоль и сохраняется для анализа.

> Эндпоинт `stocks` пропущен из-за ограничений удаленного сервера.

---

## 3️⃣ Пример вывода процесса загрузки

Ниже показан пример того, как выполняется процесс загрузки данных и обработка пагинации.  
Используется подсветка синтаксиса `console`, чтобы различать команды, успехи и ошибки:

```console
Starting fetch process...
Fetching: /api/sales
Saved page 1 (500 items) for /api/sales.
Saved page 2 (500 items) for /api/sales.
Saved page 3 (500 items) for /api/sales.
Saved page 4 (500 items) for /api/sales.
Saved page 5 (399 items) for /api/sales.
Finished /api/sales. Total saved: 2399

Fetching: /api/orders
Saved page 1 (500 items) for /api/orders.
Saved page 2 (500 items) for /api/orders.
Saved page 3 (500 items) for /api/orders.
Saved page 4 (500 items) for /api/orders.
Saved page 5 (500 items) for /api/orders.
Saved page 6 (75 items) for /api/orders.
Finished /api/orders. Total saved: 2575

Fetching: /api/stocks
HTTP 400 for /api/stocks page 1 — saved raw response for debugging.
Finished /api/stocks. Total saved: 0

Fetching: /api/incomes
Saved page 1 (56 items) for /api/incomes.
Finished /api/incomes. Total saved: 56

Done.
