<?php

declare(strict_types=1);

namespace DigitalCz\DigiSign\Endpoint;

/**
 * @covers \DigitalCz\DigiSign\Endpoint\EnvelopeTimestampRenewalsEndpoint
 */
class EnvelopeTimestampRenewalsEndpointTest extends EndpointTestCase
{
    public function testList(): void
    {
        self::endpoint()->list(['foo' => 'bar']);
        self::assertLastRequest('GET', '/api/envelopes/bar/timestamp-renewals?foo=bar');
    }

    protected static function endpoint(): EnvelopeTimestampRenewalsEndpoint
    {
        return self::dgs()->envelopes()->timestampRenewals('bar');
    }
}
