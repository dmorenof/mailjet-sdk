<?php

declare(strict_types=1);

namespace MailjetSDK\DTOs\PostV3;

final class CampaigndraftIdDetailcontentPathParams extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'draft_ID',
    ];

    /**
     * Unique numeric ID for the campaign draft you want to manage the content for.
     */
    public int $draft_ID;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'draft_ID' => is_int($value) ? $this->draft_ID = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
