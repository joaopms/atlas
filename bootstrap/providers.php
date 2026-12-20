<?php

use App\Domains\Expenses\ExpensesServiceProvider;
use App\Domains\Inventory\InventoryServiceProvider;
use App\Providers\AppServiceProvider;
use App\Providers\Filament\AdminPanelProvider;

return [
    AppServiceProvider::class,
    AdminPanelProvider::class,

    InventoryServiceProvider::class,
    ExpensesServiceProvider::class,
];
