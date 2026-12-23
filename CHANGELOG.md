# Изменения

## 0.3.1 (23.12.2026)

Дополнено:

- Событие вебхука `message.deleted`: клиент или менеджер удалил сообщение (только по явной подписке).
- Событие `message.edited` приходит и из Instagram: клиент изменил сообщение в Direct.
- `message.story_reply` в событии `message.incoming` и `story_reply` у сообщений истории диалога: клиент ответил на историю Instagram (id и ссылка, ссылка Meta живёт около суток).
- `deleted_at` у сообщений истории диалога.

## 0.3.0 (23.12.2026)

Новые методы:

- `$client->conversations->sendMessage()`: ответить в диалог текстом или файлом, можно цитатой (`POST /conversations/{conversation_id}/messages`).
- `$client->conversations->updateMessage()`: изменить своё отправленное сообщение (`PATCH /conversations/{conversation_id}/messages/{message_id}`).
- `$client->conversations->deleteMessage()`: удалить своё сообщение (`DELETE /conversations/{conversation_id}/messages/{message_id}`).

Дополнено:

- Событие вебхука `message.edited`: клиент или менеджер изменил сообщение (только по явной подписке).
- `message.reply_to` в событиях `message.incoming` и `message.outgoing`: на какое сообщение ответили цитатой.
- `reply_to`, `is_edited` и `edited_at` у сообщений в истории диалога.
- Коды ошибок `message_not_found` и `not_editable`.

## 0.2.0 (21.12.2026)

Новые методы:

- `$client->embed->createLink()`: ссылка на окно чата Wazzapo для сотрудника вашей CRM (`POST /embed/links`).
- `$client->embed->listUsers()` и `listUsersAll()`: сотрудники CRM с доступом к окну (`GET /embed/users`).
- `$client->embed->deleteUser()`: убрать сотрудника CRM и освободить место тарифа (`DELETE /embed/users/{crm_user_id}`).
- `$client->contacts->upsert()`: создать или изменить контакт по номеру (`POST /contacts/upsert`).
- `$client->messages->list()` и `listAll()`: сообщения всех диалогов аккаунта (`GET /messages`).
- `$client->account->get()`: чей ключ, тариф и среда, для проверки подключения (`GET /account`).

Дополнено:

- `body_parameters` у шаблона в `messages.send`: короткая запись значений переменных текста.
- Канал `messenger` в фильтрах `channel` у номеров и диалогов.
- `crm_user` у отправителя в событиях вебхуков: сотрудник CRM, написавший из окна.
- Коды ошибок `embed_sites_not_set`, `seats_exhausted`, `crm_user_not_found`.
- README: раздел «Окно чата в CRM».

Прежние методы и их аргументы не изменились.

## 0.1.1 (19.10.2026)

- Примеры: бот с кнопками, заявка с сайта в сделку, приём вебхуков (папка examples, в пакет не входит).
- Последний аргумент методов один массив: фильтры запроса и настройки вызова вместе.

## 0.1.0 (2026-10-19)

Первая версия для API v2.

- Все 49 методов API v2: номера, сообщения, шаблоны, файлы, контакты, переписки, воронки, сделки, задачи,
  сотрудники, вебхуки.
- Повторы при 429, 5xx и сбое сети с учётом Retry-After, Idempotency-Key на каждый POST.
- Исключения по статусу и коду ошибки, `listAll()` для списков, проверка подписи вебхука v2.
- `WebhookVerificationException`: секрет обязателен (пустой или false из `getenv` даёт ошибку), несколько
  подписей через запятую, `Webhooks::deliveryId()` для отсева повторов.
- `BadRequestException` (400), `UnprocessableEntityException` (422) и `ValidationException::fields()`.
- Код ошибки не бывает пустым: CONNECTION_ERROR, TIMEOUT, MISSING_API_KEY, FILE_NOT_FOUND, PAGINATION_LOOP
  и код по статусу для ответа не в формате API.
- `Retry-After` датой HTTP, остановка при повторе курсора, ключ скрыт в `var_export` и `serialize`.
