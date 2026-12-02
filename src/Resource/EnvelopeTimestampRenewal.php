<?php

declare(strict_types=1);

namespace DigitalCz\DigiSign\Resource;

use DateTime;

class EnvelopeTimestampRenewal extends BaseResource
{
    public string $id;

    public DateTime $createdAt;

    public string $type;

    public DateTime $timestampAt;

    public ?Timestamp $timestamp = null;

    public ?EnvelopeDocument $document = null;
}
