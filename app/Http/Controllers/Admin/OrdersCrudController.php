<?php

namespace App\Http\Controllers\Admin;

use App\Models\Order;
use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;

class OrdersCrudController extends CrudController
{
    use \Backpack\CRUD\app\Http\Controllers\Operations\ListOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\UpdateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\ShowOperation;

    public function setup()
    {
        CRUD::setModel(Order::class);
        CRUD::setRoute(config('backpack.base.route_prefix') . '/orders');
        CRUD::setEntityNameStrings('Order', 'Orders');
    }

    protected function setupListOperation()
    {
        CRUD::column('invoice')->label('Invoice');
        CRUD::column('customer_name')->label('Customer');
        CRUD::column('total')->type('number');
        CRUD::column('status');
    }

    protected function setupUpdateOperation()
    {
        CRUD::field('status')->type('select_from_array')->options([
            'pending'     => 'Pending',
            'confirmed'   => 'Confirmed',
            'processing'  => 'Processing',
            'done'        => 'Done',
        ])->label('Order Status');
    }
}
