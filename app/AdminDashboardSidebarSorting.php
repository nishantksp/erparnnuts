<?php

namespace App;

enum AdminDashboardSidebarSorting: int
{
    
     case QUOTES = 1;
    case PRODUCTS = 3;
    case CATEGORIES = 7;
    case BRANDS = 8;
     case INVOICES = 2;
case ADMINS = 6;
    case CLIENTS = 4;
    case TAXES = 11;
    
   
   
    case PAYMENT_QR_CODES = 9;
    case TRANSACTIONS = 10;
    case PAYMENTS = 5;
    case INVOICE_TEMPLATES = 12;
    case SETTINGS = 13;
    case COUNTRIES = 14;
}
