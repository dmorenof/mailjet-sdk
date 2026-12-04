<?php

declare(strict_types=1);

namespace MailjetSDK\DTOs\GetV3;

final class GraphstatisticsQueryParams extends \SDKGenerator\Runtime\DTO
{
    /**
     * Retrieves stats evolution only for the specified Campaign ID.
     */
    public int $CampaignID;
    /**
     * Retrieves stats evolution only for messages sent to the specified contact ID.
     */
    public int $ContactID;
    /**
     * Retrieves stats evolution only for the specified contact list ID.
     */
    public int $ContactsList;
    /**
     * Retrieves stats evolution only for the campaign with the specified Custom Value.
     */
    public string $CustomCampaign;
    /**
     * Retrieves stats evolution only for messages sent from the specified Sender Email address.
     */
    public string $From;
    /**
     * Retrieves stats evolution only for messages sent from the specified domain.
     */
    public string $FromDomain;
    /**
     * Retrieves stats evolution only for messages sent from the sender address with the specified ID.
     */
    public int $FromID;
    /**
     * Retrieves stats evolution only for messages sent after the specified timestamp. Mandatory along with `ToTS`, unless `Period` is specified instead. Both Unix timestamp (e.g. 1514764800) and RFC3339 (2018-01-01T00:00:00) formats are accepted.
     */
    public string $FromTS;
    /**
     * Retrieves stats evolution only for a specific type of messages:
     *
     * - `1` - Transactional
     * - `2` - Marketing
     * - `3` - Unknown
     *
     */
    public int $FromType;
    /**
     * When true, will retrieve stats evolution only for deleted campaigns. When false, stats for deleted campaigns will be excluded from the response.
     */
    public bool $IsDeleted;
    /**
     * When true, will retrieve stats evolution only for campaigns created with the Legacy template builder. When false, campaigns created with the Legacy builder will be excluded from the response.
     */
    public bool $IsNewsletterTool;
    /**
     * When true, will retrieve stats evolution only for starred campaigns. When false, starred campaigns will be excluded from the response.
     */
    public bool $IsStarred;
    /**
     * Limit the response to a select number of returned objects.
     *
     * Default value: `10`. Maximum value: `1000`
     *
     */
    public int $Limit;
    /**
     * Retrieves stats evolution only for messages with the specified status:
     *
     * - `0` (Processed)
     * - `1` (Queued)
     * - `2` (Sent)
     * - `3` (Opened)
     * - `4` (Clicked)
     * - `5` (Bounce)
     * - `6` (Spam)
     * - `7` (Unsub)
     * - `8` (Blocked)
     * - `9` (SoftBounce)
     * - `10` (HardBounce)
     * - `11` (Deferred)
     *
     */
    public int $MessageStatus;
    /**
     * Retrieve a list of objects starting from a certain offset. Combine this query parameter with `Limit` to retrieve a specific section of the list of objects.
     *
     * Default value: `0`
     *
     */
    public int $Offset;
    /**
     * Retrieves stats evolution only for messages sent between the start of the selected period and the current timestamp. Mandatory, unless FromTS and ToTS are specified instead.
     *
     * - `Day` - since the start of the current day
     * - `Week` - since the start of the current week
     * - `Month` - since the start of the current month
     * - `Year` - since the start of the current year
     *
     */
    public string $Period;
    /**
     * Scale of the time intervals for the statistics:
     *
     * - `Hour`
     * - `Day`
     * - `Week`
     * - `Month`
     * - `Year`
     *
     */
    public string $Scale;
    /**
     * Specify a property name for this query parameter to sort the objects in `Data`. By default the sorting is ascending. When a property name is postfixed with DESC (i.e. `property_name+DESC`), the sort order will be descending.
     *
     * Note: Both the `Sort` query parameter and the option to select a descending order are not available for every property.
     *
     */
    public string $Sort;
    /**
     * Timeshift for the `RefTimeStamp` in seconds. Used to convert the timestamp from its initial value to a different time zone. Submitted as a multiple of 3600 (negative values are accepted).
     *
     * Example: a `TimeShift=7200` will convert a `RefTimeStamp` from `2018-02-01T00:00:00` to `2018-01-31T22:00:00-2:00`
     *
     */
    public int $TimeShift;
    /**
     * Retrieves stats evolution only for messages sent before the specified timestamp. Mandatory along with `FromTS`, unless `Period` is specified instead. Both Unix timestamp (e.g. 1514764800) and RFC3339 (2018-01-01T00:00:00) formats are accepted.
     */
    public string $ToTS;
    /**
     * Retrieves stats evolution only for messages triggered by the specified automation workflow.
     */
    public int $WorkflowID;
    /**
     * Set the value of this query parameter to `1` to retrieve the overall number of objects returned by this request for your API Key. No list of results will be returned - the objects will simply be counted.
     *
     * Default value: `0`
     *
     * Note: When you send a request without the `countOnly` query parameter, `Count` and `Total` will only return the number of extracted elements and not the overall number.
     *
     */
    public bool $countOnly;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'CampaignID' => is_int($value) ? $this->CampaignID = $value : parent::assignMember($name, $value),
            'ContactID' => is_int($value) ? $this->ContactID = $value : parent::assignMember($name, $value),
            'ContactsList' => is_int($value) ? $this->ContactsList = $value : parent::assignMember($name, $value),
            'CustomCampaign' => is_string($value) ? $this->CustomCampaign = $value : parent::assignMember($name, $value),
            'From' => is_string($value) ? $this->From = $value : parent::assignMember($name, $value),
            'FromDomain' => is_string($value) ? $this->FromDomain = $value : parent::assignMember($name, $value),
            'FromID' => is_int($value) ? $this->FromID = $value : parent::assignMember($name, $value),
            'FromTS' => is_string($value) ? $this->FromTS = $value : parent::assignMember($name, $value),
            'FromType' => is_int($value) ? $this->FromType = $value : parent::assignMember($name, $value),
            'IsDeleted' => is_bool($value) ? $this->IsDeleted = $value : parent::assignMember($name, $value),
            'IsNewsletterTool' => is_bool($value) ? $this->IsNewsletterTool = $value : parent::assignMember($name, $value),
            'IsStarred' => is_bool($value) ? $this->IsStarred = $value : parent::assignMember($name, $value),
            'Limit' => is_int($value) ? $this->Limit = $value : parent::assignMember($name, $value),
            'MessageStatus' => is_int($value) ? $this->MessageStatus = $value : parent::assignMember($name, $value),
            'Offset' => is_int($value) ? $this->Offset = $value : parent::assignMember($name, $value),
            'Period' => is_string($value) ? $this->Period = $value : parent::assignMember($name, $value),
            'Scale' => is_string($value) ? $this->Scale = $value : parent::assignMember($name, $value),
            'Sort' => is_string($value) ? $this->Sort = $value : parent::assignMember($name, $value),
            'TimeShift' => is_int($value) ? $this->TimeShift = $value : parent::assignMember($name, $value),
            'ToTS' => is_string($value) ? $this->ToTS = $value : parent::assignMember($name, $value),
            'WorkflowID' => is_int($value) ? $this->WorkflowID = $value : parent::assignMember($name, $value),
            'countOnly' => is_bool($value) ? $this->countOnly = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
