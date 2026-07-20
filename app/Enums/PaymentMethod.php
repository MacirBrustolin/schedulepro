<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case Cash = 'cash';
    case CreditCard = 'credit_card';
    case Pix = 'pix';
    case MercadoPago = 'mercado_pago';
    case Stripe = 'stripe';
}
