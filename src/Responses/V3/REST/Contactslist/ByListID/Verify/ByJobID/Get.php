<?php

declare(strict_types=1);

namespace MailjetSDK\Responses\V3\REST\Contactslist\ByListID\Verify\ByJobID;

final class Get extends \SDKGenerator\Runtime\DTO
{
    /**
     * Indicates the number of objects in the `Data` array.
     * Format: int64
     */
    public int $Count;
    /**
     * An array containing the results of the contact list verification.
     */
    public \MailjetSDK\Collections\V3\REST\Contactslist\ByListID\Verify\ByJobID\Get\ByJobIDDataCollection $Data;
    /**
     * Indicates the number of objects in the `Data` array.
     * Format: int64
     */
    public int $Total;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'Count' => is_int($value) ? $this->Count = $value : parent::assignMember($name, $value),
            'Data' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->Data = new \MailjetSDK\Collections\V3\REST\Contactslist\ByListID\Verify\ByJobID\Get\ByJobIDDataCollection(\SDKGenerator\Runtime\Hydrator::models($value, \MailjetSDK\DTOs\Output\ContactslistVerifyData::class)) : parent::assignMember($name, $value),
            'Total' => is_int($value) ? $this->Total = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
