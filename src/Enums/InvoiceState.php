<?php

declare(strict_types=1);

namespace Elegantly\Invoices\Enums;

use Elegantly\Invoices\Contracts\HasLabel;

enum InvoiceState: string implements HasLabel
{
    // Shared
    case Draft = 'draft';
    case Pending = 'pending';
    case Canceled = 'canceled';

    // Invoices
    case Paid = 'paid';
    case PartiallyPaid = 'partially_paid';
    case Refunded = 'refunded';
    case PartiallyRefunded = 'partially_refunded';

    // Quotes
    case Accepted = 'accepted';
    case Rejected = 'rejected';
    case Expired = 'expired';

    public function getLabel(): string
    {
        return match ($this) {
            self::Draft => __('invoices::invoice.states.draft'),
            self::Pending => __('invoices::invoice.states.pending'),
            self::PartiallyPaid => __('invoices::invoice.states.partially_paid'),
            self::Paid => __('invoices::invoice.states.paid'),
            self::PartiallyRefunded => __('invoices::invoice.states.partially_refunded'),
            self::Refunded => __('invoices::invoice.states.refunded'),
            self::Canceled => __('invoices::invoice.states.canceled'),
            self::Accepted => __('invoices::invoice.states.accepted'),
            self::Rejected => __('invoices::invoice.states.rejected'),
            self::Expired => __('invoices::invoice.states.expired'),
        };
    }

    public function trans(): string
    {
        return $this->getLabel();
    }
}
