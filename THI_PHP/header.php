<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <title>V_Store - Sale Items</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background: #fafafa;
    }

    /* Thanh header màu cam */
    .top-header {
      background: #d9534f;
      color: white;
      font-size: 28px;
      font-weight: bold;
      padding: 10px 20px;
    }

    .sub-header {
      background: #d9534f;
      color: white;
      padding: 8px 20px;
      font-size: 20px;
      margin-bottom: 20px;
      font-weight: 500;
    }

    .sale-title {
      text-align: center;
      font-size: 26px;
      color: #d9534f;
      font-weight: bold;
      margin-bottom: 20px;
    }

    /* Nút Add New */
    .add-btn {
      background: #d9534f;
      color: white !important;
      padding: 8px 16px;
      border-radius: 4px;
      transition: transform 0.2s ease, background-color 0.2s ease;
      display: inline-block;
    }

    /* Hiệu ứng hover phóng to + đổi màu nhẹ */
    .add-btn:hover {
      transform: scale(1.05);
      background: #c64541;
      color: white !important;
    }

    /* Header bảng */
    table thead {
      background: #d9534f;
      color: white;
    }

    /* Icon sửa / xóa */
    .icon-btn {
      color: #d9534f;
      font-size: 20px;
      margin-right: 10px;
      transition: transform 0.2s ease;
      text-decoration: none;
    }

    /* Icon hover phóng to */
    .icon-btn:hover {
      transform: scale(1.2);
      color: #b93d39;
    }
  </style>
</head>

<body>

<div class="top-header">V_Store &nbsp; | &nbsp; Items</div>
<div class="sub-header"></div>

<div class="container">
  <div class="sale-title">Sale Items</div>
