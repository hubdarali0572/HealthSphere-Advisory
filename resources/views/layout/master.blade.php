<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="description" content="Responsive Laravel Admin Dashboard Template based on Bootstrap 5">
    <meta name="author" content="NobleUI">
    <meta name="keywords"
        content="nobleui, bootstrap, bootstrap 5, bootstrap5, admin, dashboard, template, responsive, css, sass, html, laravel, theme, front-end, ui kit, web">
    <link rel="icon" type="image/png" href="{{ asset('assets/images/others/finance-advisory-logo.png') }}">

    <title>@yield('title') Finance Advisory</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <!-- End fonts -->

    <!-- FontAwesome CDN -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">


    <!-- CSRF Token -->
    <meta name="_token" content="{{ csrf_token() }}">

    <!-- <link rel="shortcut icon" href="{{ asset('/favicon.ico') }}"> -->

    <!-- plugin css -->
    <link href="{{ asset('assets/fonts/feather-font/css/iconfont.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/plugins/perfect-scrollbar/perfect-scrollbar.css') }}" rel="stylesheet" />
    <!-- end plugin css -->

    @stack('plugin-styles')


    <!-- common css -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet" />
    <!-- end common css -->

    @stack('style')
    
    {{-- hide scrollbar --}}
    <style>
        html,
        body {
            overflow: auto;
            -ms-overflow-style: none;
            scrollbar-width: none;
            scroll-behavior: smooth;
            margin: 0;
            padding: 0;

        }

        html::-webkit-scrollbar,
        body::-webkit-scrollbar {
            display: none;
        }

        .hide-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        .hide-scrollbar::-webkit-scrollbar {
            display: none;
        }
    </style>

    {{-- listing css --}}

    <style>
        /* Badge Styles */
        .gradient-badge {
            display: inline-block;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            color: white;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.1);
            cursor: default;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .gradient-badge:hover {
            transform: translateY(-2px);
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.15);
        }


        /* User Type Badges */
        .badge-superadmin-gradient {
            background-color: #007bff;
        }

        /* Blue */
        .badge-user-gradient {
            background-color: #6c757d;
        }

        /* Gray */

        /* Avatar Circle */
        .avatar-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: #6c757d;
            /* Standard gray */
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 0.9rem;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s ease;
        }

        .avatar-circle:hover {
            transform: scale(1.1);
        }

        /* Action Buttons */
        .action-btn {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            border: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            color: white;
        }

        .view-btn-gradient {
            background-color: #198754;
        }

        /* Blue */
        .edit-btn-gradient {
            background-color: #0dcaf0;
        }

        /* Teal */
        .delete-btn-gradient {
            background-color: #dc3545;
        }

        /* Red */

        .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
        }

        /* Table Row Hover Effect */
        .table-row-hover {
            transition: all 0.2s ease;
        }

        .table-row-hover:hover {
            background-color: rgba(0, 0, 0, 0.03);
        }

        /* Buttons inside table */
        .btn-sm {
            font-size: 0.85rem;
        }

        /* Modal Badge & Button Styling */
        .modal-body .badge {
            font-size: 0.8rem;
        }

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .gradient-badge {
                font-size: 0.75rem;
                /* padding: 4px 10px; */
            }

            .action-btn {
                width: 32px;
                height: 32px;
            }

            .avatar-circle {
                width: 35px;
                height: 35px;
                font-size: 0.8rem;
            }
        }
    </style>

    {{-- view page category/subcategory/blogs --}}

    <style>
        /* Professional Detail View Styles */

        /* Page Breadcrumb */
        .page-breadcrumb {
            margin-bottom: 2rem;
        }

        .page-breadcrumb h4 {
            font-size: 1.5rem;
            font-weight: 600;
            color: #2c3e50;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .page-breadcrumb h4 i {
            color: #0dcaf0;
        }

        /* Main Detail Card */
        .detail-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .detail-banner {
            height: 140px;
            background: linear-gradient(135deg, #0dcaf0 0%, #2c3e50 100%);
            position: relative;
        }

        .detail-content {
            padding: 40px;
        }

        /* Media Cards */
        .media-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 24px;
            margin-bottom: 40px;
            margin-top: -60px;
        }

        .media-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            height: 320px;
            position: relative;
            border: 2px solid #ecf0f1;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .media-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
        }

        .media-icon-badge {
            position: absolute;
            top: 12px;
            right: 12px;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
            z-index: 10;
        }

        .media-icon-badge i {
            color: #0dcaf0;
            font-size: 1.2rem;
        }

        .media-content {
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .media-preview {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .media-placeholder {
            text-align: center;
            color: #95a5a6;
        }

        .media-placeholder i {
            font-size: 3.5rem;
            margin-bottom: 16px;
            color: #bdc3c7;
        }

        .media-placeholder p {
            font-size: 0.9rem;
            color: #7f8c8d;
        }

        .audio-wrapper {
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 30px;
            background: #ecf0f1;
            border-radius: 8px;
        }

        .audio-wrapper i {
            color: #0dcaf0;
            margin-bottom: 20px;
        }

        .audio-wrapper audio {
            margin-top: 10px;
        }

        /* Info Grid */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 24px;
            margin-bottom: 40px;
        }

        .info-card {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 28px;
            border-left: 4px solid #0dcaf0;
        }

        .info-item {
            margin-bottom: 24px;
        }

        .info-item:last-child {
            margin-bottom: 0;
        }

        .info-label {
            font-size: 0.85rem;
            color: #7f8c8d;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 600;
        }

        .info-label i {
            color: #0dcaf0;
        }

        .info-value {
            font-size: 1.1rem;
            font-weight: 600;
            color: #2c3e50;
            word-wrap: break-word;
        }

        .info-value-small {
            font-size: 1rem;
            color: #2c3e50;
            line-height: 1.6;
        }

        /* Status Badges */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
        }

        .badge-active-gradient {
            background: #d5f4e6;
            color: #28a745;
        }

        .badge-inactive-gradient {
            background: #fadbd8;
            color: #e74c3c;
        }

        .badge-pending-gradient {
            background: #fff3cd;
            color: #f39c12;
        }

        /* Tag Badges */
        .tag-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            margin: 4px 4px 4px 0;
            border-radius: 16px;
            background: #0dcaf0;
            color: white;
            font-size: 0.85rem;
            font-weight: 500;
            transition: background 0.3s;
        }

        .tag-badge:hover {
            background: #2980b9;
        }

        /* Metric Badges */
        .gradient-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            border-radius: 20px;
            font-size: 1rem;
            font-weight: 600;
            color: white;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .badge-views-gradient {
            background: #0dcaf0;
        }

        .badge-shares-gradient {
            background: #2c3e50;
        }

        .badge-likes-gradient {
            background: #95a5a6;
        }

        /* Description Cards */
        .description-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
            margin-bottom: 24px;
        }

        .description-header {
            background: #0dcaf0;
            color: white;
            padding: 18px 28px;
            font-weight: 600;
            font-size: 1.05rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .description-content {
            padding: 28px;
            background: #f8f9fa;
            line-height: 1.8;
            font-size: 1rem;
            color: #2c3e50;
        }

        .description-content p {
            margin-bottom: 1rem;
        }

        .description-content p:last-child {
            margin-bottom: 0;
        }

        /* Action Buttons */
        .action-divider {
            margin: 40px 0;
            border-top: 2px solid #ecf0f1;
        }

        .action-buttons {
            text-align: center;
            display: flex;
            gap: 16px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .action-button {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 14px 32px;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
        }

        .back-button {
            background: #ecf0f1;
            color: #2c3e50;
        }

        .back-button:hover {
            background: #bdc3c7;
            transform: translateY(-2px);
            color: #2c3e50;
        }

        .edit-button {
            background: #0dcaf0;
            color: white;
        }

        .edit-button:hover {
            background: #2980b9;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(52, 152, 219, 0.3);
            color: white;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .detail-content {
                padding: 24px;
            }

            .media-grid {
                grid-template-columns: 1fr;
                margin-top: -40px;
            }

            .media-card {
                height: 280px;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }

            .info-card {
                padding: 20px;
            }

            .description-header {
                padding: 14px 20px;
                font-size: 1rem;
            }

            .description-content {
                padding: 20px;
            }

            .action-buttons {
                flex-direction: column;
            }

            .action-button {
                width: 100%;
                justify-content: center;
            }

            .gradient-badge {
                /* padding: 10px 18px; */
                font-size: 0.9rem;
            }
        }
    </style>

    {{-- view page User--}}
    <style>
        /* Page Breadcrumb */
        .page-breadcrumb h4 {
            font-size: 1.5rem;
            font-weight: 600;
            color: #2c3e50;
        }

        .page-breadcrumb h4 i {
            color: #0dcaf0;
        }

        /* Profile Header Card */
        .profile-header {
            background: white;
            border-radius: 16px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            margin-bottom: 30px;
        }

        .profile-banner {
            height: 160px;
            background: linear-gradient(135deg, #0dcaf0 0%, #2c3e50 100%);
            position: relative;
        }

        .profile-content {
            padding: 0 40px 40px;
            text-align: center;
            position: relative;
        }

        .profile-image-wrapper {
            margin-top: -75px;
            position: relative;
            display: inline-block;
        }

        .profile-image {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            border: 6px solid white;
            object-fit: cover;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            background: white;
        }

        .profile-image.placeholder {
            display: flex;
            align-items: center;
            justify-content: center;
            background: #ecf0f1;
        }

        .profile-image.placeholder i {
            font-size: 4rem;
            color: #95a5a6;
        }

        .status-indicator {
            position: absolute;
            bottom: 10px;
            right: 10px;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            border: 3px solid white;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
        }

        .status-indicator.active {
            background: #27ae60;
        }

        .status-indicator.inactive {
            background: #e74c3c;
        }

        .profile-name {
            font-size: 1.8rem;
            font-weight: 600;
            color: #2c3e50;
            margin-top: 20px;
            margin-bottom: 8px;
        }

        .profile-role {
            color: #7f8c8d;
            font-size: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .profile-role i {
            color: #0dcaf0;
        }

        /* Info Cards Grid */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 24px;
            margin-bottom: 30px;
        }

        .info-card {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .info-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
        }

        .card-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 24px;
            padding-bottom: 20px;
        }

        .card-icon {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            background: #0dcaf0;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .card-icon i {
            color: white;
            font-size: 1.4rem;
        }

        .card-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: #2c3e50;
        }

        /* Info Items */
        .info-item {
            background: #f8f9fa;
            padding: 18px;
            border-radius: 10px;
            margin-bottom: 12px;
            border-left: 4px solid #0dcaf0;
        }

        .info-item:last-child {
            margin-bottom: 0;
        }

        .info-item-header {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .info-icon {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .info-icon i {
            color: #0dcaf0;
            font-size: 0.9rem;
        }

        .info-label {
            font-size: 0.85rem;
            color: #7f8c8d;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
        }

        .info-value {
            font-size: 1rem;
            font-weight: 600;
            color: #2c3e50;
        }

        /* Status Badge */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 16px;
            border-radius: 50px;
            font-size: 0.9rem;
            font-weight: 600;
        }

        .status-badge.active {
            background: #d5f4e6;
            color: #27ae60;
        }

        .status-badge.inactive {
            background: #fadbd8;
            color: #e74c3c;
        }

        .status-badge i {
            font-size: 0.7rem;
        }

        /* Subscription Card Specific */
        .subscription-stats {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-top: 16px;
        }

        .stat-box {
            background: white;
            padding: 16px;
            border-radius: 8px;
            text-align: center;
            border: 1px solid #ecf0f1;
        }

        .stat-icon {
            color: #0dcaf0;
            font-size: 1.1rem;
            margin-bottom: 8px;
        }

        .stat-label {
            font-size: 0.8rem;
            color: #7f8c8d;
            margin-bottom: 4px;
        }

        .stat-value {
            font-size: 1.1rem;
            font-weight: 600;
            color: #2c3e50;
        }

        .posts-badge {
            background: #0dcaf0;
            color: white;
            padding: 6px 14px;
            border-radius: 16px;
            font-size: 0.85rem;
            font-weight: 600;
            display: inline-block;
            margin-top: 12px;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        }

        .empty-state i {
            font-size: 4rem;
            color: #bdc3c7;
            margin-bottom: 20px;
        }

        .empty-state h6 {
            color: #7f8c8d;
            font-size: 1.1rem;
            margin-bottom: 8px;
        }

        .empty-state p {
            color: #95a5a6;
            font-size: 0.9rem;
        }

        /* Action Buttons */
        .action-bar {
            background: white;
            padding: 24px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
            text-align: center;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 14px 32px;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
            margin: 0 8px;
        }

        .btn-primary {
            background: #0dcaf0;
            color: #2c3e50;
        }

        .btn-primary:hover {
            background: #2980b9;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(52, 152, 219, 0.3);
        }

        .btn-secondary {
            background: #ecf0f1;
            color: #2c3e50;
        }

        .btn-secondary:hover {
            background: #bdc3c7;
            transform: translateY(-2px);
        }

        /* Responsive */
        @media (max-width: 768px) {
            body {
                padding: 12px;
            }

            .profile-content {
                padding: 0 20px 30px;
            }

            .profile-name {
                font-size: 1.5rem;
            }

            .info-grid {
                grid-template-columns: 1fr;
                gap: 16px;
            }

            .info-card {
                padding: 20px;
            }

            .subscription-stats {
                grid-template-columns: 1fr;
            }

            .btn {
                display: flex;
                width: 100%;
                justify-content: center;
                margin: 8px 0;
            }

            .action-bar {
                padding: 16px;
            }
        }
    </style>

{{-- Subscription Styles Posts/Remaining --}}

<style>
    .dashboard-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 10px;
        width: 100%;
        max-width: 1850px;
        margin-bottom: 10px;
    }

    .stat-card {
        position: relative;
        padding: 10px 20px;
        border-radius: 10px;
        color: white;
        overflow: hidden;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        cursor: pointer;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        margin-bottom: 2px;
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(255, 255, 255, 0.1);
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .stat-card:hover::before {
        opacity: 1;
    }

    .stat-card:hover {
        transform: translateY(-2px) scale(1.02);
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
    }

    .icon-bg {
        position: absolute;
        font-size: 100px;
        right: -20px;
        bottom: -20px;
        opacity: 0.15;
        transition: all 0.4s ease;
    }

    .stat-card:hover .icon-bg {
        transform: rotate(15deg) scale(1.1);
        opacity: 0.2;
    }

    .stat-card i:not(.icon-bg) {
        font-size: 25px;
        margin-bottom: 15px;
        display: block;
        filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.2));
    }

    .stat-card h6 {
        font-size: 14px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 10px;
        opacity: 0.95;
    }

    .stat-card h3 {
        font-size: 32px;
        font-weight: 500;
        margin: 0;
        text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
    }

    /* Color themes with enhanced gradients */
    .card-purple {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .card-blue {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    }

    .card-orange {
        background: linear-gradient(135deg, #ffb347 0%, #ff8c42 100%);
    }

    .card-green {
        background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
    }

    /* Glow effects */
    .glow-purple {
        box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
    }

    .glow-purple:hover {
        box-shadow: 0 20px 50px rgba(102, 126, 234, 0.6);
    }

    .glow-blue {
        box-shadow: 0 10px 30px rgba(79, 172, 254, 0.4);
    }

    .glow-blue:hover {
        box-shadow: 0 20px 50px rgba(79, 172, 254, 0.6);
    }

    .glow-orange {
        box-shadow: 0 10px 30px rgba(255, 140, 66, 0.4);
    }

    .glow-orange:hover {
        box-shadow: 0 20px 50px rgba(255, 140, 66, 0.6);
    }

    .glow-green {
        box-shadow: 0 10px 30px rgba(17, 153, 142, 0.4);
    }

    .glow-green:hover {
        box-shadow: 0 20px 50px rgba(17, 153, 142, 0.6);
    }

    /* Responsive design */
    @media (max-width: 768px) {
        .dashboard-row {
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 10px;
        }

        .stat-card {
            padding: 25px 20px;
        }

        .stat-card h3 {
            font-size: 36px;
        }

        .icon-bg {
            font-size: 90px;
        }
    }
</style>

</head>

<body data-base-url="{{url('/')}}" id="body">

    <script src="{{ asset('assets/js/spinner.js') }}"></script>

    <div class="main-wrapper" id="app">

        @include('layout.sidebar')
        <div class="page-wrapper">
            @include('layout.header')
            <div class="page-content">
                @yield('content')
            </div>
            @include('layout.footer')
        </div>
    </div>

    <!-- base js -->
    <script src="{{ asset('js/app.js') }}"></script>
    <script src="{{ asset('assets/plugins/feather-icons/feather.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/perfect-scrollbar/perfect-scrollbar.min.js') }}"></script>
    <!-- end base js -->

    <!-- plugin js -->
    @stack('plugin-scripts')
    <!-- end plugin js -->

    <!-- common js -->
    <script src="{{ asset('assets/js/template.js') }}"></script>
    <!-- end common js -->

    @stack('custom-scripts')

</body>

</html>