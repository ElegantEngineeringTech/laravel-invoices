<?php

declare(strict_types=1);

return [
    'states' => ['draft' => 'Rascunho', 'pending' => 'Pendente', 'paid' => 'Paga', 'refunded' => 'Reembolsada', 'canceled' => 'Anulada', 'partially_paid' => 'Parcialmente paga', 'partially_refunded' => 'Parcialmente reembolsada', 'accepted' => 'Aceite', 'rejected' => 'Recusado', 'expired' => 'Expirado'],
    'types' => ['invoice' => 'Fatura', 'quote' => 'Orçamento', 'credit' => 'Nota de crédito', 'proforma' => 'Fatura proforma'],
    'pdf' => [
        'page' => 'Página', 'serial_number' => 'Número', 'due_at' => 'Vencimento', 'created_at' => 'Criada em', 'paid_at' => 'Paga em', 'description' => 'Descrição', 'from' => 'De', 'to' => 'Para', 'shipping_to' => 'Entregue a',
        'items' => ['label' => 'Descrição', 'quantity' => 'Qtd.', 'unit_price' => 'Preço unitário', 'tax' => 'Imposto', 'discount' => 'Desconto', 'amount' => 'Valor'],
        'summary' => ['tax' => 'Imposto', 'subtotal' => 'Subtotal', 'discount' => 'Desconto', 'discounted' => 'Subtotal após desconto', 'total' => 'Total'],
    ],
];
