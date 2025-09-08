@extends('layouts.master')
@section('content')
    <!-- تبويب سجلات وتقارير المبيعات مع التقارير الفرعية -->
    <div class="tab-pane fade" id="salesReports" role="tabpanel" aria-labelledby="salesReports-tab" tabindex="0">
      <h3 class="mb-4 text-teal">سجلات وتقارير المبيعات</h3>

      <!-- تبويبات فرعية للتقارير -->
      <ul class="nav nav-tabs mb-3" id="reportTabs" role="tablist">
        <li class="nav-item" role="presentation">
          <button class="nav-link active" id="topSelling-tab" data-bs-toggle="tab" data-bs-target="#topSelling" type="button" role="tab" aria-controls="topSelling" aria-selected="true">الأكثر مبيعًا</button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link" id="lowStock-tab" data-bs-toggle="tab" data-bs-target="#lowStock" type="button" role="tab" aria-controls="lowStock" aria-selected="false">السجلات الناقصة</button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link" id="orders-tab" data-bs-toggle="tab" data-bs-target="#orders" type="button" role="tab" aria-controls="orders" aria-selected="false">سجل الطلبات</button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link" id="sales-tab" data-bs-toggle="tab" data-bs-target="#sales" type="button" role="tab" aria-controls="sales" aria-selected="false">سجل مبيعات المشترك</button>
        </li>
      </ul>

      <!-- محتويات التقارير الفرعية -->
      <div class="tab-content" id="reportTabsContent">
        <!-- الأكثر مبيعًا -->
        <div class="tab-pane fade show active" id="topSelling" role="tabpanel" aria-labelledby="topSelling-tab" tabindex="0">
          <table class="table table-striped">
            <thead>
              <tr>
                <th>المنتج</th>
                <th>الكمية المباعة</th>
                <th>الإيرادات</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>هاتف ذكي</td>
                <td>150</td>
                <td>150,000 ريال</td>
              </tr>
              <tr>
                <td>سماعة لاسلكية</td>
                <td>120</td>
                <td>72,000 ريال</td>
              </tr>
              <tr>
                <td>كاميرا رقمية</td>
                <td>80</td>
                <td>88,000 ريال</td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- السجلات الناقصة -->
        <div class="tab-pane fade" id="lowStock" role="tabpanel" aria-labelledby="lowStock-tab" tabindex="0">
          <table class="table table-striped">
            <thead>
              <tr>
                <th>المنتج</th>
                <th>الكمية المتبقية</th>
                <th>الحالة</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>هاتف ذكي</td>
                <td>5</td>
                <td><span class="badge bg-warning text-dark">ناقص</span></td>
              </tr>
              <tr>
                <td>سماعة لاسلكية</td>
                <td>2</td>
                <td><span class="badge bg-warning text-dark">ناقص</span></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
@endsection
