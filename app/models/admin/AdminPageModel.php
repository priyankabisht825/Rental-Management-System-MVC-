<?php

class AdminPageModel
{
    public static function all(): array
    {
        return [

            'dashboard' => [
                'label' => 'Dashboard',
                'icon'  => 'dashboard'
            ],

            'properties' => [
                'label' => 'Properties',
                'icon'  => 'domain'
            ],

            'bookings' => [
                'label' => 'Bookings',
                'icon'  => 'calendar_month'
            ],

            'users' => [
                'label' => 'Users',
                'icon'  => 'group'
            ],

            'payments' => [
                'label' => 'Payments',
                'icon'  => 'payments'
            ],

            'reviews' => [
                'label' => 'Reviews',
                'icon'  => 'rate_review'
            ],

            'settings' => [
                'label' => 'Settings',
                'icon'  => 'settings'
            ]

        ];
    }
}