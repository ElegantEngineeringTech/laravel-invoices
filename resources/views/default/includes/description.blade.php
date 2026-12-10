@if ($invoice->description)
    <p class="mb-2 p-px text-sm">
        <strong> {{ __('invoices::invoice.pdf.description') }} </strong>
    </p>
    <div class="markdown p-px text-xs">{!! $invoice->getDescriptionHtml() !!}</div>
@endif
