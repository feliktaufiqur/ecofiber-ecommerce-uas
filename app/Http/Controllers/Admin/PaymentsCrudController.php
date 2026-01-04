<?php

namespace App\Http\Controllers\Admin;

use App\Models\Payment;
use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;

class PaymentsCrudController extends CrudController
{
    use \Backpack\CRUD\app\Http\Controllers\Operations\ListOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\UpdateOperation;

    public function setup()
    {
        CRUD::setModel(Payment::class);
        CRUD::setRoute(config('backpack.base.route_prefix') . '/payments');
        CRUD::setEntityNameStrings('payment', 'payments');
    }

    protected function setupListOperation()
    {
        CRUD::addColumn([
            'name'  => 'order.invoice',
            'label' => 'Invoice',
            'type'  => 'text',
        ]);

        CRUD::addColumn([
            'name'  => 'order.customer_name',
            'label' => 'Customer',
            'type'  => 'text',
        ]);

        CRUD::column('status')->label('Payment Status');

        CRUD::column('proof')
            ->type('image')
            ->disk('public');
    }

    protected function setupUpdateOperation()
    {
        CRUD::field('status')->type('select_from_array')->options([
            'waiting'  => 'Waiting',
            'approved' => 'Approved',
            'rejected' => 'Rejected',
        ]);
    }
}
