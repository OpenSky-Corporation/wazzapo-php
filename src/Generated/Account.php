<?php

// Создано sdk/codegen/php.py из sdk/openapi.json. Не править руками: python -m codegen php

declare(strict_types=1);

namespace Wazzapo\Generated;

use Wazzapo\HttpClient;

/** Методы account: account.get. */
final class Account
{
    public function __construct(private readonly HttpClient $http)
    {
    }

    /**
     * Аккаунт ключа
     *
     * Чей ключ: id и имя владельца аккаунта, компания, тариф и среда ключа.
     *
     * Используйте как проверку подключения (кнопка «Test connection» в n8n, Zapier, Make):
     * ответ 200 значит, что ключ действует. Ничего не меняет и не тратит лимит отправок.
     * Нужно право ключа account:read. Ошибки: 401 неверный ключ, 403 у ключа нет права account:read.
     *
     * @param array{timeout?: float, headers?: array<string, string>} $params настройки вызова
     * @return array{company?: string|null, created_at?: string|null, email: string, environment: 'live'|'sandbox', id: string, name?: string|null, plan?: string|null, timezone?: string|null}
     * @throws \Wazzapo\Exception\WazzapoException
     */
    public function get(array $params = []): array
    {
        [$query, $options] = HttpClient::splitOptions($params);
        return $this->http->request('GET', '/account', $query, null, $options, 'json');
    }
}
