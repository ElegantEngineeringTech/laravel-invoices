<?php

declare(strict_types=1);

return [
    'states' => ['draft' => 'Osnutek', 'pending' => 'Na čakanju', 'paid' => 'Plačano', 'refunded' => 'Povrnjeno', 'canceled' => 'Stornirano', 'partially_paid' => 'Delno plačano', 'partially_refunded' => 'Delno povrnjeno', 'accepted' => 'Sprejeto', 'rejected' => 'Zavrnjeno', 'expired' => 'Poteklo'],
    'types' => ['invoice' => 'Račun', 'quote' => 'Ponudba', 'credit' => 'Dobropis', 'proforma' => 'Predračun'],
    'pdf' => [
        'page' => 'Stran', 'serial_number' => 'Številka', 'due_at' => 'Rok plačila', 'created_at' => 'Ustvarjeno', 'paid_at' => 'Plačano', 'description' => 'Opis', 'from' => 'Od', 'to' => 'Za', 'shipping_to' => 'Dostavljeno na',
        'items' => ['label' => 'Opis', 'quantity' => 'Količina', 'unit_price' => 'Cena na enoto', 'tax' => 'Davek', 'discount' => 'Popust', 'amount' => 'Znesek'],
        'summary' => ['tax' => 'Davek', 'subtotal' => 'Vmesni seštevek', 'discount' => 'Popust', 'discounted' => 'Vmesni seštevek po popustu', 'total' => 'Skupaj'],
    ],
];
