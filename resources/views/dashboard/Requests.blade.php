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

        <!-- سجل الطلبات -->
        <div class="tab-pane fade" id="orders" role="tabpanel" aria-labelledby="orders-tab" tabindex="0">
          <table class="table table-striped">
            <thead>
              <tr>
                <th>رقم الطلب</th>
                <th>المنتج</th>
                <th>الكمية</th>
                <th>التاريخ</th>
                <th>الحالة</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>1001</td>
                <td>هاتف ذكي</td>
                <td>3</td>
                <td>01-08-2025</td>
                <td><span class="badge bg-success">تم التسليم</span></td>
              </tr>
              <tr>
                <td>1002</td>
                <td>كاميرا رقمية</td>
                <td>1</td>
                <td>03-08-2025</td>
                <td><span class="badge bg-warning text-dark">قيد الشحن</span></td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- سجل مبيعات المشترك -->
        <div class="tab-pane fade" id="sales" role="tabpanel" aria-labelledby="sales-tab" tabindex="0">
          <table class="table table-striped">
            <thead>
              <tr>

                <th>المنتج</th>
                <th>الكمية المباعة</th>
                <th>الإيرادات</th>
                <th>التاريخ</th>
              </tr>
            </thead>
            <tbody>
              <tr>

                <td>هاتف ذكي</td>
                <td>10</td>
                <td>10,000 ريال</td>
                <td>01-08-2025</td>
              </tr>
              <tr>
                <td>02-08-2025</td>
                <td>سماعة لاسلكية</td>
                <td>5</td>
                <td>3,000 ريال</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div class="tab-pane fade" id="logout" role="tabpanel" aria-labelledby="logout-tab" tabindex="0">
      <h3 class="text-danger">تسجيل الخروج</h3>
      <p>هل أنت متأكد أنك تريد تسجيل الخروج؟</p>
      <button class="btn btn-danger">تسجيل الخروج</button>
    </div>
  </div>
</div>

@endsection
