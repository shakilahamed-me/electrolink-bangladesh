@extends('website.layouts.master')
@section('title', 'Product Catalog | ' . ($siteInfo->name ?? 'Electrolink Bangladesh'))
@section('description', 'Browse and filter our complete range of industrial testing, power, and calibration equipment.')
@section('keyword', 'Products, industrial equipment, testing instruments, brands')
@section('image', $siteInfo->logo ?? '')
@section('url', url()->current())
@section('canonical', url()->current())

@section('content')
    @php
        $selectedCategories = $filterCategories->whereIn('id', $selectedCategoryIds ?? []);
        $selectedBrands = $filterBrands->whereIn('id', $selectedBrandIds ?? []);

        if ($selectedBrands->count() === 1 && $selectedCategories->isEmpty()) {
            $pageHeading = $selectedBrands->first()->name;
        } elseif ($selectedCategories->count() === 1 && $selectedBrands->isEmpty()) {
            $pageHeading = $selectedCategories->first()->name;
        } else {
            $pageHeading = 'All Products';
        }
        $breadcrumbTitle = $pageHeading;
    @endphp

    @include('website.pages.partials.product_catalog', [
        'items' => $items,
        'filterCategories' => $filterCategories,
        'filterBrands' => $filterBrands,
        'selectedCategoryIds' => $selectedCategoryIds ?? [],
        'selectedBrandIds' => $selectedBrandIds ?? [],
        'pageHeading' => $pageHeading,
        'breadcrumbTitle' => $breadcrumbTitle,
    ])
@endsection
