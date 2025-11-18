<?php


if (!function_exists('getRouterValue')) {
    function getRouterValue()
    {
        if (config('app.env') === 'production') {
            $__getRoutingValue = '/cork/laravel/semi-dark-menu/';
        } elseif (config('app.env') === 'pre_production') {
            $__getRoutingValue = '/cork/laravel_cork_4/semi-dark-menu/';
        } else {
            $__getRoutingValue = '/';
        }

        return $__getRoutingValue;
    }
}

