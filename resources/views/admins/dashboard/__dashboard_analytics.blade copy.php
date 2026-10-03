 <section id="dashboard-ecommerce">
     <div class="row match-height">
   
         <!-- Medal Card -->
         <div class="col-sm-6 col-md-4 col-xl-3 col-6">
             <div class="card card-congratulation-medal">
                 <div class="card-body" style="text-align: center;">
                     <h3>Active Customers</h3>
                     <strong class="mb-75 mt-2 pt-50" style="font-size:1.5rem">
                         {{ $ActiveCustomers ?? 0 }}
                     </strong>

                 </div>
             </div>
         </div>
         <!--/ Medal Card -->

         <!-- Medal Card -->
         <div class="col-sm-6 col-md-4 col-xl-3 col-6">
             <div class="card card-congratulation-medal">
                 <div class="card-body" style="text-align: center;">
                     <h3>Inactive Customers</h3>
                     <strong class="mb-75 mt-2 pt-50" style="font-size:1.5rem">
                         {{ $InactiveCustomers ?? 0 }}
                     </strong>

                 </div>
             </div>
         </div>
         <!--/ Medal Card -->

         <!-- Medal Card -->
         <div class="col-sm-6 col-md-4 col-xl-3 col-6">
             <div class="card card-congratulation-medal">
                 <div class="card-body" style="text-align: center;">
                     <h3>Orders</h3>
                     <strong class="mb-75 mt-2 pt-50" style="font-size:1.5rem">
                         {{ $orders ?? 0 }}
                     </strong>

                 </div>
             </div>
         </div>
         <!--/ Medal Card -->

         <!-- Medal Card -->
         <div class="col-sm-6 col-md-4 col-xl-3 col-6">
             <div class="card card-congratulation-medal">
                 <div class="card-body" style="text-align: center;">
                     <h3>Shipping Orders</h3>
                     <strong class="mb-75 mt-2 pt-50" style="font-size:1.5rem">
                         {{ $shippingOrders ?? 0 }}
                     </strong>

                 </div>
             </div>
         </div>
         <!--/ Medal Card -->

         <!-- Medal Card -->
         <div class="col-sm-6 col-md-4 col-xl-3 col-6">
             <div class="card card-congratulation-medal">
                 <div class="card-body" style="text-align: center;">
                     <h3>Orders Processing</h3>
                     <strong class="mb-75 mt-2 pt-50" style="font-size:1.5rem">
                         {{ $OrderProcessing ?? 0 }}
                     </strong>

                 </div>
             </div>
         </div>
         <!--/ Medal Card -->

         <!-- Medal Card -->
         <div class="col-sm-6 col-md-4 col-xl-3 col-6">
             <div class="card card-congratulation-medal">
                 <div class="card-body" style="text-align: center;">
                     <h3>Order Cancelled</h3>
                     <strong class="mb-75 mt-2 pt-50" style="font-size:1.5rem">
                         {{ $OrderCancelled ?? 0 }}
                     </strong>

                 </div>
             </div>
         </div>
         <!--/ Medal Card -->

         <!-- Medal Card -->
         <div class="col-sm-6 col-md-4 col-xl-3 col-6">
             <div class="card card-congratulation-medal">
                 <div class="card-body" style="text-align: center;">
                     <h3>Order Delivered</h3>
                     <strong class="mb-75 mt-2 pt-50" style="font-size:1.5rem">
                         {{ $OrderDelivered ?? 0 }}
                     </strong>

                 </div>
             </div>
         </div>
         <!--/ Medal Card -->

         <!-- Medal Card -->
         <div class="col-sm-6 col-md-4 col-xl-3 col-6">
             <div class="card card-congratulation-medal">
                 <div class="card-body" style="text-align: center;">
                     <h3>Total Commissions</h3>
                     <strong class="mb-75 mt-2 pt-50" style="font-size:1.5rem">
                         {{ $commissions ?? 0 }}
                     </strong>

                 </div>
             </div>
         </div>
         <!--/ Medal Card -->

         <!-- Medal Card -->
         <div class="col-sm-6 col-md-4 col-xl-3 col-6">
             <div class="card card-congratulation-medal">
                 <div class="card-body" style="text-align: center;">
                     <h3>Total Products</h3>
                     <strong class="mb-75 mt-2 pt-50" style="font-size:1.5rem">
                         {{ $Products ?? 0 }}
                     </strong>

                 </div>
             </div>
         </div>
         <!--/ Medal Card -->

         <!-- Medal Card -->
         <div class="col-sm-6 col-md-4 col-xl-3 col-6">
             <div class="card card-congratulation-medal">
                 <div class="card-body" style="text-align: center;">
                     <h3>Order Price</h3>
                     <strong class="mb-75 mt-2 pt-50" style="font-size:1.5rem">
                         {{ $orderPrice ?? 0 }}
                     </strong>

                 </div>
             </div>
         </div>
         <!--/ Medal Card -->

     </div>


 </section>
