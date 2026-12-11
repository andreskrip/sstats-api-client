# sstats-api-client

Laravel-пакет для SStats.net Football API. Packagist: `andreskrip/sstats-api-client`.

## Структура

```
src/
  SstatsClient.php              — точка входа, возвращает ресурсы
  SstatsServiceProvider.php     — auto-discovery, регистрирует 'sstats' singleton
  Facades/Sstats.php            — фасад с @method PHPDoc
  Resources/
    Resource.php                — базовый: get(), post(), normalizeQuery()
    AccountResource.php
    ExcelResource.php
    GamesResource.php
    LeaguesResource.php
    LsResource.php
    OddsResource.php
    PariResource.php
    PlayersResource.php
    SeasonsResource.php
    TeamsResource.php
config/sstats.php               — api_key, base_url, timeout
tests/
  ResourceTestCase.php          — MockHandler + history middleware, assertRequestPath/Method/QueryParam
  SstatsClientTest.php
  Resources/*Test.php           — по одному файлу на каждый ресурс
```

## Спецификация

`docs/api-v1.json` — OpenAPI v3 спецификация, источник истины.

## Важные особенности API

- **Аутентификация**: `?apikey=<key>` в query string (опционально, без ключа — shared rate limit)
- **Формат ответа**: всегда `{"status": "OK"|"error", "data": ..., "message": ...}`
- **Boolean-параметры**: API принимает строки `"true"`/`"false"`, NOT `1`/`0`. Это обрабатывается в `Resource::normalizeQuery()`.
- **Взаимоисключающие параметры** в `/Games/list`:
  - `Today` нельзя использовать вместе с `From`, `To`, `Ended`, `Upcoming`
- **`LeagueId`** — одно целое число, не список. Для списка матчей по нескольким лигам использовать `Id`.
- **`/Ls/List`** требует хотя бы один параметр фильтра (`Live`, `Upcoming`, `LeagueId`, и т.д.)
- **`/Pari/matches`** требует хотя бы один фильтр
- **`/Seasons/standings`** требует `leagueId` + `year` вместе, и сезон должен существовать
- **`/Games/glicko/{id}`** — возвращает `status=error` если для матча нет Glicko-аналитики (мало истории)
- **`/Games/text-summary`** — при успехе отвечает обычным текстом (`text/plain`), не JSON; возвращает JSON `status=error` если менее 5 матчей в истории команд

## Окружение

- Docker: Alpine PHP 8.5 CLI, `docker compose exec app <cmd>`
- `composer test` — запускает PHPUnit
- Без API ключа работает (public rate limit 30 req/min per IP)

## Что осталось сделать

- [ ] Account (требует API key)
- [ ] Excel — требует реальных gameId (не проверялось)
- [x] Games — проверено, все методы работают
- [x] Leagues — проверено ✓
- [x] Odds — проверено ✓ (liveForGame/liveChanges работают даже для завершённых матчей — пустой ответ)
- [x] Pari — проверено ✓
- [x] Players — проверено ✓
- [x] Teams — проверено ✓
- [x] Seasons — проверено ✓
- [x] Ls — проверено ✓

## Полезные ID для тестов

- `LeagueId=9` (La Liga), `LeagueId=311` (Albania), `year=2024` — standings работает
- Ls gameInfo принимает строковый ID вида `"E9CvZaQE"` (из Ls/List), не int
- Pari match/oddsHistory/events принимают `eventId` (из matchInfo.eventId в Pari/matches)