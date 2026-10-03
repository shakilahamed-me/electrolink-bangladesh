
  <div class="dashboard_left_menu" style="min-height: auto;">
    <ul class="list-unstyled">
        <li class="{{ isActiveUrl('customer.dashboard')?'active':'' }}">
            <a href="{{ route('customer.dashboard') }}">Dashboard</a>
        </li>
        <li class="{{ isActiveUrl('customer.orders')?'active':'' }}">
          <a href="{{ route('customer.orders') }}">My Order History</a>
      </li>

    </ul>

  </div>
