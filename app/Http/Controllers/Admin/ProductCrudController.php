<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\ProductRequest;
use App\Models\Product;
use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;

class ProductCrudController extends CrudController
{
    use \Backpack\CRUD\app\Http\Controllers\Operations\ListOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\CreateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\UpdateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\DeleteOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\ShowOperation;

    public function setup()
    {
        CRUD::setModel(Product::class);
        CRUD::setRoute(config('backpack.base.route_prefix') . '/products');
        CRUD::setEntityNameStrings('product', 'products');
    }

    protected function setupListOperation()
    {
        CRUD::column('name')->label('Product');
        CRUD::column('price')->type('number');
        CRUD::column('stock');

        CRUD::addColumn([
        'name'   => 'image',
        'label'  => 'Image',
        'type'   => 'image',
        'disk'   => 'public',
        'height' => '80px',
        'width'  => '80px',
    ]);


        CRUD::column('is_active')->type('boolean');
    }

    protected function setupCreateOperation()
    {
        CRUD::setValidation(ProductRequest::class);

        CRUD::field('name');
        CRUD::field('price')->type('number');
        CRUD::field('stock')->type('number');
        CRUD::field('material');
        CRUD::field('description')->type('textarea');

        CRUD::addField([
        'name'   => 'image',
        'label'  => 'Product Image',
        'type'   => 'upload',
        'upload' => true,
        'disk'   => 'public',
    ]);


        CRUD::field('is_active')->type('checkbox')->default(true);
    }

    protected function setupUpdateOperation()
    {
        $this->setupCreateOperation();
    }
}
