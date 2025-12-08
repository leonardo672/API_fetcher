# Проект API Fetcher

## 📌 Краткое резюме

- **Цель:** Автоматически загружать данные с нескольких API и сохранять их в базу данных MySQL с использованием Laravel.  
- **Команда для запуска:** `php artisan api:fetch-all`  
- **Результат:** Данные из `/api/sales`, `/api/orders`, `/api/stocks`, `/api/incomes` сохраняются в соответствующие таблицы с отметкой времени.  
- **Онлайн-просмотр базы данных:** [https://homam.ct.ws/](https://homam.ct.ws/) — здесь находятся наши таблицы для наглядной проверки результата работы.

---

## Основные моменты

1. Поддержка пагинации для полного сбора всех данных.  
2. Автоматическая обработка всех страниц и эндпоинтов без прерываний.  
3. Прозрачное логирование процессов выгрузки.  

---

## Эндпоинты проекта

Проект работает с четырьмя API-эндпоинтами:

- `/api/sales` — продажи / sales  
- `/api/orders` — заказы / orders  
- `/api/stocks` — остатки / stocks  
- `/api/incomes` — доходы / incomes  

### ⚡ Особенности эндпоинта `/api/stocks`

Для корректной работы необходимо учитывать правила валидации дат:  

- `dateFrom` — после вчерашнего дня и до завтрашнего (фактически сегодня по серверу).  
- `dateTo` — позже `dateFrom`.  
- Учитывать часовой пояс сервера при генерации дат.  

**Пример в коде:**

```php
$dateFrom = date('Y-m-d'); // сегодня по серверу
$dateTo   = date('Y-m-d', strtotime('+2 days')); // дата после dateFrom
```

---

## Пример вывода процесса загрузки

Ниже показан пример того, как выполняется процесс загрузки данных и обработка пагинации.  
Используется подсветка синтаксиса `console`, чтобы различать команды, успехи и ошибки:

```console
Starting fetch process...
Fetching: /api/sales
No more items for /api/sales at page 1.
Finished /api/sales. Total saved: 0
Fetching: /api/orders
Saved page 1 (18 items) for /api/orders.
Finished /api/orders. Total saved: 18
Fetching: /api/stocks
Saved page 1 (100 items) for /api/stocks.
Saved page 2 (100 items) for /api/stocks.
Saved page 3 (100 items) for /api/stocks.
Saved page 4 (100 items) for /api/stocks.
Saved page 5 (100 items) for /api/stocks.
Saved page 6 (100 items) for /api/stocks.
Saved page 7 (100 items) for /api/stocks.
Saved page 8 (100 items) for /api/stocks.
Saved page 9 (100 items) for /api/stocks.
Saved page 10 (100 items) for /api/stocks.
Saved page 11 (100 items) for /api/stocks.
Saved page 12 (100 items) for /api/stocks.
Saved page 13 (100 items) for /api/stocks.
Saved page 14 (100 items) for /api/stocks.
Saved page 15 (100 items) for /api/stocks.
Saved page 16 (100 items) for /api/stocks.
Saved page 17 (100 items) for /api/stocks.
Saved page 18 (100 items) for /api/stocks.
Saved page 19 (100 items) for /api/stocks.
Saved page 20 (100 items) for /api/stocks.
Saved page 21 (100 items) for /api/stocks.
Saved page 22 (100 items) for /api/stocks.
Saved page 23 (100 items) for /api/stocks.
Saved page 24 (100 items) for /api/stocks.
Saved page 25 (100 items) for /api/stocks.
Saved page 26 (100 items) for /api/stocks.
Saved page 27 (100 items) for /api/stocks.
Saved page 28 (100 items) for /api/stocks.
Saved page 29 (65 items) for /api/stocks.
Finished /api/stocks. Total saved: 2865
Fetching: /api/incomes
Saved page 1 (1 items) for /api/incomes.
Finished /api/incomes. Total saved: 1
Done.

