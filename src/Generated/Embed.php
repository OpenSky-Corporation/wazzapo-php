<?php

// Создано sdk/codegen/php.py из sdk/openapi.json. Не править руками: python -m codegen php

declare(strict_types=1);

namespace Wazzapo\Generated;

use Wazzapo\HttpClient;

/** Методы embed: embed.create_link, embed.delete_user, embed.list_users. */
final class Embed
{
    public function __construct(private readonly HttpClient $http)
    {
    }

    /**
     * Ссылка на окно чата для сотрудника CRM
     *
     * Ссылка на окно чата Wazzapo для одного сотрудника вашей CRM: откройте её в iframe на странице CRM.
     *
     * Окно показывает диалоги, переписку, отправку текста, файлов и шаблонов и работает без входа в Wazzapo.
     * view=global: все диалоги, как раздел «Чат». view=card: один клиент по client_phone или contact_id.
     * Ссылка работает сутки (expires_at): запрашивайте новую при каждом открытии страницы. Каждому сотруднику
     * своя ссылка. Сотрудник без учётной записи в команде занимает место тарифа, пока его не уберут через
     * DELETE /embed/users/{crm_user_id}. Окно открывается только на сайтах из кабинета: «API» → «Окно в CRM».
     * Отправлять из окна можно при оплаченном тарифе, смотреть переписку на любом.
     * Повтор запроса безопасен: выдаст новую ссылку, место тот же сотрудник второй раз не занимает. Idempotency-Key
     * здесь не действует: сохранённый ответ держал бы секрет ссылки, а мы храним только его хеш.
     * Ошибки: 409 embed_sites_not_set, 403 seats_exhausted (занято и лимит в error.details), 404
     * phone_number_not_found, 404 contact_not_found, 422 invalid_phone, 403 FORBIDDEN ключ без права управлять
     * командой.
     *
     * Поля тела запроса:
     * - client_phone (string|null): Для view=card: телефон клиента, например 77071234567, плюс можно. Переписки ещё
     *   нет: окно предложит написать первым
     * - contact_id (string|null): Для view=card вместо телефона: id контакта из GET /contacts, например
     *   6712f0c4a1b2c3d4e5f60719
     * - crm_user (array<string, mixed>, обязательно): Сотрудник вашей CRM, который откроет окно
     * - lang ('ru'|'kk'|'en'): Язык окна: ru, kk или en
     * - phone_number_ids (list<string>|null): Только диалоги этих номеров и каналов: phone_number_id из GET /phone-
     *   numbers. Не передан: все каналы, которые видит сотрудник
     * - view ('global'|'card'): global: список диалогов и переписка, как раздел «Чат» кабинета. card: только
     *   переписка одного клиента, для карточки клиента в CRM: передайте client_phone или contact_id
     *
     * @param array{client_phone?: string|null, contact_id?: string|null, crm_user: array<string, mixed>, lang?: 'ru'|'kk'|'en', phone_number_ids?: list<string>|null, view?: 'global'|'card'} $body
     * @param array{idempotency_key?: string, timeout?: float, headers?: array<string, string>} $params настройки вызова
     * @return array{crm_user: array<string, mixed>, expires_at: string, link_id: string, seats: array<string, mixed>, url: string, view: string}
     * @throws \Wazzapo\Exception\WazzapoException
     */
    public function createLink(array $body, array $params = []): array
    {
        [$query, $options] = HttpClient::splitOptions($params);
        return $this->http->request('POST', '/embed/links', $query, $body, $options, 'json');
    }

    /**
     * Убрать сотрудника CRM
     *
     * Сотрудник CRM больше не открывает окно: его ссылки перестают работать, место тарифа освобождается.
     *
     * Новая ссылка через POST /embed/links вернёт доступ и снова займёт место, если оно есть.
     * Ошибки: 404 crm_user_not_found, 403 FORBIDDEN ключ без права управлять командой.
     *
     * @param string $crmUserId id сотрудника в вашей CRM: crm_user.id из POST /embed/links или id из GET /embed/users, например 42
     * @param array{timeout?: float, headers?: array<string, string>} $params настройки вызова
     * @return null
     * @throws \Wazzapo\Exception\WazzapoException
     */
    public function deleteUser(string $crmUserId, array $params = []): ?array
    {
        [$query, $options] = HttpClient::splitOptions($params);
        return $this->http->request('DELETE', '/embed/users/' . rawurlencode($crmUserId), $query, null, $options, 'json');
    }

    /**
     * Сотрудники CRM с доступом к окну
     *
     * Сотрудники CRM, которым выдавали ссылку и которых не убрали, по имени.
     *
     * takes_seat=true: сотрудник занимает место тарифа. last_seen_at: когда он последний раз открывал окно.
     * Ошибки: 403 FORBIDDEN ключ без права управлять командой.
     *
     * Параметры запроса:
     * - limit (int): Сколько записей на странице, от 1 до 200
     * - cursor (string|null): next_cursor из прошлого ответа; без него первая страница
     *
     * @param array{limit?: int, cursor?: string|null, timeout?: float, headers?: array<string, string>} $params необязательные параметры запроса (описание выше) и настройки вызова
     * @return array{data: list<array<string, mixed>>, has_more: bool, next_cursor?: string|null}
     * @throws \Wazzapo\Exception\WazzapoException
     */
    public function listUsers(array $params = []): array
    {
        [$query, $options] = HttpClient::splitOptions($params);
        return $this->http->request('GET', '/embed/users', $query, null, $options, 'json');
    }

    /**
     * Все страницы embed.list_users подряд: обходит next_cursor сам.
     *
     * @param array{limit?: int, cursor?: string|null, timeout?: float, headers?: array<string, string>} $params необязательные параметры запроса (описание выше) и настройки вызова
     * @return \Generator<int, array{created_at: string, email?: string|null, id: string, last_seen_at?: string|null, name: string, takes_seat: bool}>
     */
    public function listUsersAll(array $params = []): \Generator
    {
        [$query, $options] = HttpClient::splitOptions($params);
        return $this->http->paginate('/embed/users', $query, $options);
    }
}
