<?php

declare(strict_types=1);

namespace DigitalCz\DigiSign\Resource;

use DateTime;

class AccountBilling extends BaseResource
{
    public bool $api;

    public string $customerId;

    public bool $hasSubscription;

    public string $planName;

    public string $productType;

    public bool $batchSending;

    public ?DateTime $billingPeriodStart;

    public ?DateTime $billingPeriodEnd;

    public ?DateTime $limitsPeriodStart;

    public ?DateTime $limitsPeriodEnd;

    public ?DateTime $cancelAt;

    public int $userUsage;

    public ?int $userLimit;

    public ?int $userContactLimit;

    public int $envelopeUsage;

    public ?int $envelopeLimit;

    public int $smsUsage;

    public int $bankIdConnectUsage;

    public int $bankIdIdentifyUsage;

    public int $bankIdIdentifyPlusUsage;

    public bool $branding;

    public bool $brandingPlus;

    public bool $timestamps;

    public bool $timestampsAtsa;

    public bool $timestampsPostSignum;

    public bool $timestampsRenewal;

    public bool $fileCertificates;

    public int $fileSizeLimit;

    public bool $identify;

    public bool $signatureScenarios;

    public bool $smsId;

    public bool $emailSender;

    public bool $identifyAi;

    public ?int $identifyAiLimit;

    public ?int $identifyNoneOrManualLimit;

    public int $identifyAiUsage;

    public int $identifyNoneOrManualUsage;

    public bool $automaticTagsPlacement;

    public bool $textTag;

    public bool $checkboxTag;

    public bool $attachmentTag;

    public bool $dateOfSignatureTag;

    public bool $optionalSignature;

    public bool $recipientRoleCc;

    public bool $recipientRoleApprover;

    public bool $smsNotifications;

    public bool $bulkSigning;

    public bool $hasBillingEnabled;

    public ?string $subscriptionStatus = null;

    public int $accountContactLimit;

    public int $accountContactUsage;

    public bool $bankIdSign;

    public bool $bankIdQSign;

    public bool $bankIdAuthentication;

    public bool $certificateAkv;

    public bool $certificateRemoteSign;

    public bool $inPersonSigning;

    public bool $autosign;

    public bool $advancedSettings;

    public int $activeAccountUsage;

    public int $accountLimit;

    public ?int $templateLimit = null;

    public int $templateUsage;

    public ?int $accountGroupLimit = null;

    public int $accountGroupUsage;

    public int $recipientLimit;

    public string $billingProfileId;

    public string $billingProfileStatus;
}
