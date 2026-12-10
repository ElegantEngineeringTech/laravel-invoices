<?php

declare(strict_types=1);

use Brick\Money\Money;
use Elegantly\Invoices\Collections\InvoiceDiscountCollection;
use Elegantly\Invoices\Collections\InvoiceTaxCollection;
use Elegantly\Invoices\Collections\PdfInvoiceItemCollection;
use Elegantly\Invoices\InvoiceDiscount;
use Elegantly\Invoices\InvoiceTax;
use Elegantly\Invoices\Pdf\PdfInvoice;
use Elegantly\Invoices\Pdf\PdfInvoiceItem;

it('[PdfInvoice] can denormalize amounts', function () {
    $invoice = new PdfInvoice(
        items: new PdfInvoiceItemCollection([
            $item1 = new PdfInvoiceItem(
                unit_price: Money::of(40, 'EUR'),
                quantity: 1,
                discounts: new InvoiceDiscountCollection([
                    $discount1 = new InvoiceDiscount(
                        amount: Money::of(4, 'EUR'),
                    ),
                ]),
                taxes: new InvoiceTaxCollection([
                    $tax1 = new InvoiceTax(
                        amount: Money::of('7.2', 'EUR'),
                    ),
                ]),
            ),
            $item2 = new PdfInvoiceItem(
                unit_price: Money::of(60, 'EUR'),
                quantity: 1,
                discounts: new InvoiceDiscountCollection([
                    $discount2 = new InvoiceDiscount(
                        amount: Money::of(6, 'EUR'),
                    ),
                ]),
                taxes: new InvoiceTaxCollection([
                    $tax2 = new InvoiceTax(
                        amount: Money::of('10.8', 'EUR'),
                    ),
                ]),
            ),
        ])
    );

    $invoice->denormalize();

    expect($invoice->subtotal_amount)->toCost(Money::of(100, 'EUR'));
    expect($invoice->discount_amount)->toCost(Money::of(10, 'EUR'));
    expect($invoice->tax_amount)->toCost(Money::of(18, 'EUR'));
    expect($invoice->total_amount)->toCost(Money::of(108, 'EUR'));

});

it('[PdfInvoice] renders the description as markdown', function () {
    $invoice = new PdfInvoice(
        description: "**Thank you** for your _business_.\n\n- [Contact us](https://example.com)\n- Net 30",
    );

    expect($invoice->getDescriptionHtml())
        ->toContain('<strong>Thank you</strong>')
        ->toContain('<em>business</em>')
        ->toContain('<li><a href="https://example.com">Contact us</a></li>')
        ->toContain('<li>Net 30</li>');

    expect($invoice->view()->render())
        ->toContain('<strong>Thank you</strong>')
        ->toContain('<li>Net 30</li>');
});

it('[PdfInvoice] preserves single line breaks in the description', function () {
    $invoice = new PdfInvoice(description: "Line one\nLine two");

    expect($invoice->getDescriptionHtml())->toBe("<p>Line one<br />\nLine two</p>");
});

it('[PdfInvoice] escapes raw html in the description', function () {
    $invoice = new PdfInvoice(
        description: "Hello <script>alert(1)</script>\n\n<img src=\"/etc/passwd\">",
    );

    expect($invoice->getDescriptionHtml())
        ->not->toContain('<script>')
        ->not->toContain('<img')
        ->toContain('&lt;script&gt;');

    expect($invoice->view()->render())
        ->not->toContain('<script>alert(1)</script>')
        ->not->toContain('<img src="/etc/passwd">');
});

it('[PdfInvoice] removes unsafe links from the description', function () {
    $invoice = new PdfInvoice(
        description: '[click](javascript:alert(1))',
    );

    expect($invoice->getDescriptionHtml())
        ->not->toContain('javascript:')
        ->toContain('click');
});

it('[PdfInvoice] renders images in the description', function () {
    $invoice = new PdfInvoice(
        description: '![Logo](https://example.com/logo.png)',
    );

    expect($invoice->getDescriptionHtml())
        ->toBe('<p><img src="https://example.com/logo.png" alt="Logo" /></p>');
});

it('[PdfInvoice] has no description html without a description', function (?string $description) {
    $invoice = new PdfInvoice(description: $description);

    expect($invoice->getDescriptionHtml())->toBeNull();
    expect($invoice->view()->render())->not->toContain('class="markdown');
})->with([null, '']);
