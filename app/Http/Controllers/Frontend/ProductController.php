<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Our products
    public function tractorSolutions()
    {
        return view('frontend.products.tractors-tractor-solutions');
    }

    public function tractorAttachedEquipment()
    {
        return view('frontend.products.tractor-attached-equipment');
    }

    public function sanitationUtilityVehicles()
    {
        return view('frontend.products.sanitation-utility-vehicles');
    }

    public function agriculturalMachineryTools()
    {
        return view('frontend.products.agricultural-machinery-tools');
    }

    public function microIrrigationSystems()
    {
        return view('frontend.products.micro-irrigation-agricultural-support');
    }

    public function ruralUtilityMobilityEquipment()
    {
        return view('frontend.products.rural-utility-mobility-equipment');
    }

    public function foodProcessingMachinesAndEquipment()
    {
        return view('frontend.products.food-processing-machines-equipment');
    }
}
