<?php
global $theme, $userData;
?>


<div class="dashboard-margin">
        <div class="dashboard-header">
            <h1 class="entry-title entry-title-profile">My Records</h1>
        </div>
    <div class="single-content"></div>
    <div class="row dashboard_property_list user_dashboard_panel">
        <h1 class="entry-title entry-title-profile" style="margin-bottom: 10px">My Rental</h1>
        <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th class="col-md-6">Property</th>
                        <th class="col-md-2">Status</th>
                        <th class="col-md-2">Period</th>
                        <th class="col-md-2">Landlord</th>
                    </tr>
                </thead>
                <tbody>
                <!---<tr>
                    <td>2-Bedroom Apartment, East Legon</td>
                    <td><span class="badge bg-success">Approved</span></td>
                    <td>July - Sept 2025</td>
                    <td>Kwame Yeboah</td>
                </tr> -->
                </tbody>
            </table>
        <h4 class="no_favorites">You don't have any rental made!</h4>
    </div>

    <div class="row dashboard_property_list user_dashboard_panel">
        <h1 class="entry-title entry-title-profile" style="margin-bottom: 10px">My Bookings</h1>
        <table class="table table-bordered table-striped">
            <thead>
            <tr>
                <th class="col-md-4">Property</th>
                <th class="col-md-2">Booking Status</th>
                <th class="col-md-2 text-center">Viewing Date</th>
                <th class="col-md-2 text-center">View</th>
                <th class="col-md-2 text-center">Action</th>
            </tr>
            </thead>
            <tbody>
              <?php $theme->getMyBooking($userData->user_name);?>
            </tbody>
        </table>
<!--        <h4 class="no_favorites">You don't have any reservations made!</h4>-->
    </div>
</div>
