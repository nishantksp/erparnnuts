<?php

namespace App;

enum ClientDashboardSidebarSorting: int
{
    case DASHBOARD = 1;
    case PRODUCTS  = 2;
    case CART      = 3;
    case INVOICES  = 4;
    case ORDERS    = 5;
}
