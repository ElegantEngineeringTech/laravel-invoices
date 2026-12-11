<?php

declare(strict_types=1);

use Elegantly\Invoices\Collections\InvoiceDiscountCollection;
use Elegantly\Invoices\Collections\InvoiceTaxCollection;
use Elegantly\Invoices\Models\Invoice;
use Elegantly\Invoices\Models\InvoiceItem;
use Illuminate\Support\Facades\DB;

it('stores null taxes and discounts as SQL NULL', function () {
    $item = InvoiceItem::factory()
        ->for(Invoice::factory())
        ->create([
            'taxes' => null,
            'discounts' => null,
        ]);

    $row = DB::table('invoice_items')->where('id', $item->id)->first();

    expect($row->taxes)->toBeNull();
    expect($row->discounts)->toBeNull();

    $item->refresh();

    expect($item->taxes)->toBeNull();
    expect($item->discounts)->toBeNull();
});

it('stores an empty collection by default for taxes and discounts', function () {
    $item = InvoiceItem::factory()
        ->for(Invoice::factory())
        ->create();

    $row = DB::table('invoice_items')->where('id', $item->id)->first();

    expect($row->taxes)->toBe('[]');
    expect($row->discounts)->toBe('[]');

    $item->refresh();

    expect($item->taxes)->toBeInstanceOf(InvoiceTaxCollection::class)->toBeEmpty();
    expect($item->discounts)->toBeInstanceOf(InvoiceDiscountCollection::class)->toBeEmpty();
});
