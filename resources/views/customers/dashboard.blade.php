@extends('customers.layouts.master')
@section('description', 'Tools E-commerce')
@section('title', 'Tools')
@section('customer_content')
<div class="dashboard_main_content">
    <!-- statistics part -->
    <div class="content_widget_title">
      <h4>Statistics</h4>
    </div>
    <div class="statistics_widget">
      <div class="row">
        <div class="col-lg-4">
          <div class="statistics_widget_item">
            <div class="icon d-flex justify-content-center align-items-center">
              <div class="info">
                <i class="fa-solid fa-shopping-cart"></i>
                <div class="text">
                  <h3>{{ $totalOrders }}</h3>
                  <h6>Orders</h6>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="statistics_widget_item">
            <div class="icon d-flex justify-content-center align-items-center">
              <div class="info ">
                <i class="fa-solid fa-heart" style="color: rgb(255, 86, 36);"></i>
                <div class="text">
                    <h3>{{ $totalFavoriteProducts }}</h3>
                  <h6>Favourites</h6>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>


  </div>
@endsection
