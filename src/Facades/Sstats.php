<?php

namespace Andreskrip\SstatsApiClient\Facades;

use Andreskrip\SstatsApiClient\Resources\AccountResource;
use Andreskrip\SstatsApiClient\Resources\ExcelResource;
use Andreskrip\SstatsApiClient\Resources\GamesResource;
use Andreskrip\SstatsApiClient\Resources\LeaguesResource;
use Andreskrip\SstatsApiClient\Resources\LsResource;
use Andreskrip\SstatsApiClient\Resources\OddsResource;
use Andreskrip\SstatsApiClient\Resources\PariResource;
use Andreskrip\SstatsApiClient\Resources\PlayersResource;
use Andreskrip\SstatsApiClient\Resources\SeasonsResource;
use Andreskrip\SstatsApiClient\Resources\TeamsResource;
use Illuminate\Support\Facades\Facade;

/**
 * @method static AccountResource  account()
 * @method static ExcelResource    excel()
 * @method static GamesResource    games()
 * @method static LeaguesResource  leagues()
 * @method static LsResource       ls()
 * @method static OddsResource     odds()
 * @method static PariResource     pari()
 * @method static PlayersResource  players()
 * @method static SeasonsResource  seasons()
 * @method static TeamsResource    teams()
 */
class Sstats extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'sstats';
    }
}
