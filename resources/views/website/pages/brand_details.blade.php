@extends('website.layouts.master')
@section('title', $brand->meta_title ?? $brand->name)
@section('description', $brand->meta_description ?? 'Discover ' . ($brand->name ?? 'engineering brand') . ' products at Electrolink Bangladesh.')
@section('keyword', $brand->meta_keywords ?? ($brand->name ?? 'Brand') . ', trusted engineering partners, testing equipment')
@section('image', asset($brand->logo))
@section('url', url()->current())
@section('canonical', url()->current())

@section('content')
    @include('website.pages.partials.product_catalog', [
        'items' => $products,
        'filterCategories' => $filterCategories,
        'filterBrands' => $filterBrands,
        'selectedCategoryIds' => $selectedCategoryIds ?? [],
        'selectedBrandIds' => $selectedBrandIds ?? [$brand->id],
        'pageHeading' => $brand->name,
        'breadcrumbTitle' => $brand->name,
    ])
@endsection
