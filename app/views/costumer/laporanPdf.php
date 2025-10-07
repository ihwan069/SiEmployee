<?php date_default_timezone_set('Asia/Makassar'); ?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Halaman <?= $data["title"]; ?></title>

  <style type="text/css">
    html {
      font-size: 10px;
      -webkit-tap-highlight-color: rgba(0, 0, 0, 0);
    }

    body {
      font-family: "Helvetica Neue", Helvetica, Arial, sans-serif;
      font-size: 14px;
      line-height: 1.42857143;
      color: #333;
      background-color: #fff;
    }

    table {
      border-spacing: 0;
      border-collapse: collapse
    }

    td,
    th {
      padding: 5px;
    }

    .table {
      border-collapse: collapse !important;
    }

    .table td,
    .table th {
      background-color: #fff !important;
    }

    .table-bordered th,
    .table-bordered td {
      border: 1px solid #bbb !important;
    }

    .table {
      width: 100%;
      max-width: 100%;
      margin-bottom: 20px;
    }

    .table>thead>tr>th,
    .table>tbody>tr>th,
    .table>tfoot>tr>th,
    .table>thead>tr>td,
    .table>tbody>tr>td,
    .table>tfoot>tr>td {
      padding: 8px;
      line-height: 1.42857143;
      vertical-align: top;
      border-top: 1px solid #ddd;
    }

    .table>thead>tr>th {
      vertical-align: bottom;
      border-bottom: 2px solid #ddd;
    }

    .table>caption+thead>tr:first-child>th,
    .table>colgroup+thead>tr:first-child>th,
    .table>thead:first-child>tr:first-child>th,
    .table>caption+thead>tr:first-child>td,
    .table>colgroup+thead>tr:first-child>td,
    .table>thead:first-child>tr:first-child>td {
      border-top: 0;
    }

    .table>tbody+tbody {
      border-top: 2px solid #ddd;
    }

    .table .table {
      background-color: #fff;
    }

    .table-condensed>thead>tr>th,
    .table-condensed>tbody>tr>th,
    .table-condensed>tfoot>tr>th,
    .table-condensed>thead>tr>td,
    .table-condensed>tbody>tr>td,
    .table-condensed>tfoot>tr>td {
      padding: 5px;
    }

    .table-bordered {
      border: 1px solid #ddd;
    }

    .table-bordered>thead>tr>th,
    .table-bordered>tbody>tr>th,
    .table-bordered>tfoot>tr>th,
    .table-bordered>thead>tr>td,
    .table-bordered>tbody>tr>td,
    .table-bordered>tfoot>tr>td {
      border: 1px solid #ddd;
    }

    .table-bordered>thead>tr>th,
    .table-bordered>thead>tr>td {
      border-bottom-width: 2px;
    }

    .table-striped>tbody>tr:nth-of-type(odd) {
      background-color: #f9f9f9;
    }

    .table-hover>tbody>tr:hover {
      background-color: #f5f5f5;
    }

    .text-left {
      text-align: left;
    }

    .text-right {
      text-align: right;
    }

    .text-center {
      text-align: center;
    }

    .text-justify {
      text-align: justify;
    }

    .text-nowrap {
      white-space: nowrap;
    }

    .text-lowercase {
      text-transform: lowercase;
    }

    .text-uppercase {
      text-transform: uppercase;
    }

    .text-capitalize {
      text-transform: capitalize;
    }

    .pull-right {
      float: right !important;
    }

    .pull-left {
      float: left !important;
    }

    .lulus {
      background-color: #4eee94;
    }

    .tdklulus {
      background-color: #ff3030;
    }

    .kop {
      text-align: center;
      border-bottom: 2px solid #000;
      margin-bottom: 20px;
      padding-bottom: 10px;
      position: relative;
    }

    .kop-img {
      position: absolute;
      top: 0;
      left: 0;
      width: 70px;
    }

    .kop h2 {
      margin: 0;
      font-size: 20px;
    }

    .kop p {
      margin: 2px 0;
      font-size: 12px;
    }

    th,
    td {
      /* border: 1px solid #000; */
      padding: 6px;
      font-size: 11px;
    }

    .baris-td,
    .baris-th {
      border: 1px solid #000;
    }

    th {
      background: #f2f2f2;
      text-align: center;
    }

    .footer {
      margin-top: 50px;
      width: 100%;
    }

    .footer .ttd {
      width: 300px;
      float: right;
      text-align: center;
    }
  </style>
</head>

<body>
  <div style="border-bottom:2px solid #000; padding-bottom:10px; margin-bottom:20px;">
    <table width="100%" style="border:none; border-collapse:collapse;">
      <tr>
        <td>
          <h1 style="font-size: 5.5rem; font-weight: bolder;">i<span style="font-size: 5rem; font-weight: bolder;">a</span><span style="font-size: 4rem;">c</span></h1>
        </td>
        <td style="text-align:center; padding-left: -65px;">
          <h1 style="margin:0; font-size:26px;">Ihwan Adli Company</h1>
          <p style="margin:0; font-size:16px;">Jl. Gontoran, Desa Gontoran, Kec. Lingsar, Mataram - Indonesia</p>
          <p style="margin:0; font-size: 10px; color: blue; margin-top: 5px;">Email: contact@ihwancomp.com | Telp: (0877) 08284 384</p>
        </td>
      </tr>
    </table>
  </div>


  <p style="text-align:right; font-size:11px;">Tanggal: <?= date("d F Y"); ?></p>

  <h3 style="text-align:center; margin-bottom:10px;">LAPORAN DATA CUSTOMER</h3>

  <table>
    <thead>
      <tr class="baris-th">
        <th class="baris-th">No</th>
        <th class="baris-th">Nama</th>
        <th class="baris-th">Email</th>
        <th class="baris-th">Telepon</th>
        <th class="baris-th">Alamat</th>
        <th class="baris-th">Keterangan</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($data["costumer"] as $key => $dtCost): ?>
        <tr class="baris-td">
          <td style="text-align:center;" class="baris-td"><?= $key + 1; ?></td>
          <td class="baris-td"><?= htmlspecialchars($dtCost['name']); ?></td>
          <td class="baris-td"><?= htmlspecialchars($dtCost['email']); ?></td>
          <td class="baris-td"><?= htmlspecialchars($dtCost['phone']); ?></td>
          <td class="baris-td"><?= htmlspecialchars($dtCost['address']); ?></td>
          <td class="baris-td"><?= htmlspecialchars($dtCost['note']); ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <div style="width:100%; margin-top:50px;">
    <div style="text-align:right; margin-right:50px;">
      <p style="margin:0;">Mataram, <?= date("d F Y"); ?></p>
      <p style="margin:0;">Manager</p>
      <br><br><br><br>
      <p style="margin:0; font-weight:bold; text-decoration:underline;">( Ihwan Adli, S. Kom. )</p>
      <p style="margin:0;">Nip. 1901010 069 2025</p>
    </div>
  </div>
</body>

</html>