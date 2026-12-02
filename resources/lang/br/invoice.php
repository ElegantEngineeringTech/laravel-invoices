<?php

declare(strict_types=1);

return [
    'states' => ['draft' => 'Rascunho', 'pending' => 'Pendente', 'paid' => 'Paga', 'refunded' => 'Reembolsada', 'canceled' => 'Cancelada', 'partially_paid' => 'Parcialmente paga', 'partially_refunded' => 'Parcialmente reembolsada', 'accepted' => 'Aceito', 'rejected' => 'Recusado', 'expired' => 'Expirado'],
    'types' => ['invoice' => 'Nota fiscal', 'quote' => 'Orçamento', 'credit' => 'Nota de crédito', 'proforma' => 'Nota fiscal proforma'],
    'pdf' => [
        'page' => 'Página', 'serial_number' => 'Número', 'due_at' => 'Vencimento', 'created_at' => 'Criada em', 'paid_at' => 'Paga em', 'description' => 'Descrição', 'from' => 'De', 'to' => 'Para', 'shipping_to' => 'Entregue a',
        'items' => ['label' => 'Descrição', 'quantity' => 'Qtd.', 'unit_price' => 'Preço unitário', 'tax' => 'Imposto', 'discount' => 'Desconto', 'amount' => 'Valor'],
        'summary' => ['tax' => 'Imposto', 'subtotal' => 'Subtotal', 'discount' => 'Desconto', 'discounted' => 'Subtotal após desconto', 'total' => 'Total'],
    ],
];
