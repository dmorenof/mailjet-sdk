<?php

declare(strict_types=1);

namespace MailjetSDK\Responses\V3\REST\Contactslist\ByListID\Managemanycontacts;

final class Post extends \SDKGenerator\Runtime\DTO
{
    /**
     * Indicates the number of objects in the `Data` array.
     * Format: int64
     */
    public int $Count;
    /**
     * A JSON array containing a list of objects returned by this endpoint.
     */
    public \MailjetSDK\Collections\V3\REST\Contactslist\ByListID\Managemanycontacts\Post\ManagemanycontactsDataCollection $Data;
    /**
     * Indicates the number of objects in the `Data` array.
     * Format: int64
     */
    public int $Total;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'Count' => is_int($value) ? $this->Count = $value : parent::assignMember($name, $value),
            'Data' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->Data = new \MailjetSDK\Collections\V3\REST\Contactslist\ByListID\Managemanycontacts\Post\ManagemanycontactsDataCollection(\SDKGenerator\Runtime\Hydrator::models($value, \MailjetSDK\DTOs\Action\IDContactslistManageManyContacts::class)) : parent::assignMember($name, $value),
            'Total' => is_int($value) ? $this->Total = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
