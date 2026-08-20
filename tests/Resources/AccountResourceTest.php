<?php

namespace Andreskrip\SstatsApiClient\Tests\Resources;

use Andreskrip\SstatsApiClient\Resources\AccountResource;
use Andreskrip\SstatsApiClient\Tests\ResourceTestCase;

class AccountResourceTest extends ResourceTestCase
{
    public function test_info_sends_get_to_correct_path(): void
    {
        $payload  = ['id' => 42, 'email' => 'user@example.com'];
        $resource = new AccountResource($this->makeClient([$this->jsonResponse($payload)]));

        $result = $resource->info();

        $this->assertRequestMethod('GET');
        $this->assertRequestPath('/Account/Info');
        $this->assertSame($payload, $result);
    }
}
