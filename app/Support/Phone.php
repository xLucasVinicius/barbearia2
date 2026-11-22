<?php

namespace App\Support;

/**
 * Telefone (WhatsApp) brasileiro: guardado só com números, com DDD.
 */
class Phone
{
    /**
     * Remove tudo que não for número: "(11) 91234-5678" vira "11912345678".
     */
    public static function digits(?string $phone): string
    {
        return preg_replace('/\D+/', '', (string) $phone) ?? '';
    }

    /**
     * Formata para exibir: "11912345678" vira "(11) 91234-5678".
     */
    public static function format(?string $phone): string
    {
        $digits = self::digits($phone);

        return match (strlen($digits)) {
            11 => sprintf('(%s) %s-%s', substr($digits, 0, 2), substr($digits, 2, 5), substr($digits, 7)),
            10 => sprintf('(%s) %s-%s', substr($digits, 0, 2), substr($digits, 2, 4), substr($digits, 6)),
            default => $digits,
        };
    }
}
