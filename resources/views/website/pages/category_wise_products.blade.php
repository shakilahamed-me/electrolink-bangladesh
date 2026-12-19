@extends('website.layouts.master')
@section('title', $categoryInfo->meta_title ?? $categoryInfo->name)
@section('description', $categoryInfo->meta_description ?? 'Explore ' . ($categoryInfo->name ?? 'our collection') . ' at Electrolink Bangladesh.')
@section('keyword', $categoryInfo->meta_keywords ?? ($categoryInfo->name ?? 'Category') . ', engineering solutions, testing, calibration')
@section('image', $categoryInfo->image ? asset($categoryInfo->image) : imageNotFound())
@section('url', url()->current())
@section('canonical', url()->current())

@push('style')
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [{
    "@type": "ListItem",
    "position": 1,
    "name": "Home",
    "item": "{{ url('/') }}"
  },{
    "@type": "ListItem",
    "position": 2,
    "name": "{{ $categoryInfo->name }}",
    "item": "{{ url()->current() }}"
  }]
}
</script>
@endpush

@section('content')
    @php
        $selectedCategoryIds = $categoryInfo->type === 'Main' ? [$categoryInfo->id] : ($categoryInfo->parent_id ? [$categoryInfo->parent_id] : []);
        $activeSubLabel = $categoryInfo->type !== 'Main' ? $categoryInfo->name : null;
    @endphp

    @include('website.pages.partials.product_catalog', [
        'items' => $items,
        'filterCategories' => $filterCategories,
        'filterBrands' => $filterBrands,
        'selectedCategoryIds' => $selectedCategoryIds,
        'selectedBrandIds' => [],
        'activeSubLabel' => $activeSubLabel,
        'pageHeading' => $categoryInfo->name,
        'breadcrumbTitle' => $categoryInfo->name,
    ])
@endsection
