<?php

namespace App\Enums;

/**
 * Perfil de acesso de cada usuário.
 */
enum Role: string
{
    case Owner = 'owner';
    case Barber = 'barber';
    case Client = 'client';

    public function label(): string
    {
        return match ($this) {
            self::Owner => __('Owner'),
            self::Barber => __('Barber'),
            self::Client => __('Client'),
        };
    }

    /**
     * Nome da rota que cada perfil vê logo depois de entrar.
     */
    public function homeRoute(): string
    {
        return match ($this) {
            self::Owner => 'owner.dashboard',
            self::Barber => 'schedule',
            self::Client => 'client.appointments',
        };
    }
}
